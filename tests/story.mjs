import {chromium} from 'playwright'
import sharp from 'sharp'
import {execFileSync} from 'node:child_process'
import assert from 'node:assert/strict'
import {mkdirSync} from 'node:fs'
const path=process.env.CAPTURE_DIR||'docs/capturas/v2'
const base=new URL(process.env.SITE_BASE||'http://127.0.0.1:8000').origin+'/'
const b=await chromium.launch({executablePath:process.env.CHROME_PATH})
const errors=[]
async function checkKeyboardJump(){
 const failures=[]
 for(const [width,height] of [[320,640],[1440,900]]){
  const page=await b.newPage({viewport:{width,height}})
  page.setDefaultTimeout(4000)
  for(const paused of [false,true]){
   await page.goto(base+'#tratamento')
   if(paused)await page.locator('#pause').press('Enter')
   await page.locator('#jump').press('Enter')
   await page.waitForURL(base+'#microscopia')
   await page.locator('.explanation').waitFor({state:'visible'})
   assert.ok(await page.locator('#chapter-title:focus').count())
   const top=await page.locator('.stage').evaluate(el=>el.getBoundingClientRect().top)
   assert.ok(Math.abs(top)<3)
   await page.keyboard.press('Tab')
   if(!await page.locator('.explanation .more:focus').count()){
    failures.push({width,paused,focus:await page.evaluate(()=>document.activeElement.textContent.trim())})
   }
  }
  await page.close()
 }
 assert.deepEqual(failures,[])
}

async function checkMobileJump(){
 const viewport={width:390,height:844}
 const touch=await b.newPage({viewport,hasTouch:true})
 touch.setDefaultTimeout(4000)
 await touch.goto(base)
 await touch.locator('.scroll').tap()
 await touch.waitForURL(base+'#tratamento')
 await touch.locator('#jump').tap()
 await touch.waitForURL(base+'#microscopia')
 await touch.locator('.explanation .more').waitFor({state:'visible'})
 assert.ok(await touch.locator('.stage').evaluate(el=>Math.abs(el.getBoundingClientRect().top)<3))
 await touch.close()

 for(const mode of ['reduce','saveData','noJS']){
  const page=await b.newPage({viewport,javaScriptEnabled:mode!=='noJS',
   reducedMotion:mode==='reduce'?'reduce':'no-preference'})
  if(mode==='saveData')await page.addInitScript(()=>Object.defineProperty(navigator,'connection',{value:{saveData:true}}))
  const films=[]
  page.on('request',r=>{if(r.url().endsWith('.mp4'))films.push(r.url())})
  await page.goto(base+'#microscopia')
  assert.ok(await page.locator('#jump').isHidden(),mode)
  assert.ok(await page.locator('.explanation .more').isVisible(),mode)
  await page.keyboard.press('Tab')
  assert.ok(await page.locator('.explanation .more:focus').count(),mode)
  assert.deepEqual(films,[],mode)
  await page.close()
 }
}

try{
if(!process.argv.includes('record')){
 await checkKeyboardJump()
 await checkMobileJump()
}
for(const [width,height] of [[390,844],[1440,900],[768,1024],[1920,1080]]){
 const record=process.argv.includes('record')&&[390,1440].includes(width)
 if(process.argv.includes('record')&&!record)continue
 const viewport={width,height}
 const folder=path+'/depois/'+width
 mkdirSync(folder,{recursive:true})
 const page=await b.newPage({viewport,recordVideo:record?{dir:folder,size:viewport}:undefined})
 page.on('pageerror',e=>errors.push(e.message))
 page.on('response',r=>{if(r.status()>=400)errors.push([r.url(),r.status()])})
 await page.goto(base)
 await page.evaluate(()=>document.fonts.ready)
 const videos=page.locator('video')
 assert.equal(await videos.count(),2)
 assert.ok(await videos.evaluateAll(v=>v.filter(x=>x.currentSrc).length<2))
 async function snap(name){
    const image=await page.screenshot({path:folder+'/'+name+'.png'})
    return {input:await sharp(image).resize(width<1000?238:500).png().toBuffer()}
 }
 const tiles=[await snap('abertura')]
 const go=async p=>page.evaluate(p=>{
   const section=document.querySelector('#tratamento')
   scrollTo(0,section.offsetTop+(section.offsetHeight-section.querySelector('.stage').offsetHeight)*p)
 },p)
 if(record){
   await page.waitForTimeout(900)
   await page.evaluate(()=>document.querySelector('.scroll').click())
   await page.waitForTimeout(650)
   for(let step=0;step<=195;step++){await go(step/195);await page.waitForTimeout(57)}
   await page.waitForTimeout(1100)
   await page.evaluate(()=>document.querySelector('#breno').scrollIntoView({behavior:'smooth'}))
   await page.waitForTimeout(1800)
   const video=page.video()
   await page.close()
   await video.saveAs(folder+'/navegacao.webm')
   await video.delete()
   execFileSync('ffmpeg',['-loglevel','error','-y','-i',folder+'/navegacao.webm','-pix_fmt','yuv420p','-c:v','libx264','-crf','19','-movflags','+faststart',folder+'/navegacao.mp4'])
   console.log('Gravação',width)
   continue
 }else await page.locator('.scroll').click()
 const frames=[]
 for(const [key,n] of [['inicio',0],['meio',.5],['fim',1]]){
   await go(n===.5?.295:n)
   await page.waitForTimeout(200)
   await go(n)
   await page.waitForTimeout(380)
   tiles.push(await snap(key))
   frames.push(await videos.evaluateAll(v=>v.map(x=>[x.readyState,x.currentTime,x.getVideoPlaybackQuality().totalVideoFrames])))
 }
 console.log(width,JSON.stringify(frames))
 const {width:w,height:h}=await sharp(tiles[0].input).metadata()
 await sharp({create:{width:w*2,height:h*2,channels:3,background:'#fff'}}).composite(tiles.map((a,i)=>({...a,left:i%2*w,top:Math.floor(i/2)*h}))).png().toFile(path+'/check'+width+'.png')
 assert.ok(frames[1][0][1]>3 && frames[1][1][1]>1 && frames[2][1][1]>4)
 assert.ok(frames[1][0][2]>frames[0][0][2] && frames[2][1][2]>frames[1][1][2])
 await page.goto(base+'#tratamento')
 await page.waitForTimeout(360)
 assert.ok(Math.abs(await page.locator('.stage').evaluate(el=>el.getBoundingClientRect().top))<2)
 await page.locator('#pause').click()
 const frozen=await videos.first().evaluate(v=>v.currentTime)
 await go(.37)
 await page.waitForTimeout(150)
 assert.equal(await videos.first().evaluate(v=>v.currentTime),frozen)
 await page.locator('#jump').click()
 await page.waitForTimeout(240)
 assert.ok(await page.locator('.explanation').isVisible())
 await page.goto(base+'contato')
 await page.goto(base+'#microscopia')
 await page.locator('.explanation').waitFor({state:'visible',timeout:3000})
 assert.ok(await page.locator('.stage').evaluate(el=>Math.abs(el.getBoundingClientRect().top)<3))
 await page.close()
}
assert.deepEqual(errors,[])
}finally{await b.close()}
