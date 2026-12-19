import {chromium} from 'playwright'
import sharp from 'sharp'
import {readFileSync,writeFileSync,mkdirSync} from 'node:fs'
import {execFileSync} from 'node:child_process'
const out='public/media/breno-v2',temp='storage/app/studio'
for(const dir of [out,temp])mkdirSync(dir,{recursive:true})
const b=await chromium.launch({executablePath:process.env.CHROME_PATH,args:['--enable-unsafe-swiftshader']})
try{
const page=await b.newPage()
page.on('pageerror',console.error)
await page.route('http://studio.local/**',route=>{
 const path=new URL(route.request().url()).pathname
 if(path==='/')return route.fulfill({contentType:'text/html',body:'<script type="importmap">{"imports":{"three":"/build/three.module.js","three/addons/":"/examples/jsm/"}}</script><script type="module" src="/scene.js"></script>'})
 return route.fulfill({contentType:'text/javascript',body:readFileSync(path==='/scene.js'?'scripts/studio/scene.js':'node_modules/three'+path)})
})
await page.goto('http://studio.local/')
const decode=s=>Buffer.from(s.split(',')[1],'base64')
async function frame(args){return decode(await page.evaluate(a=>window.draw(a),args))}
for(const [name,clip] of [['molar','porcelana'],['lente','foco']]){
 if(process.argv[2]==='preview'){
   await sharp(await frame({name,still:true,t:0,width:1920})).resize(1600).webp({quality:90}).toFile(out+'/'+name+'.webp')
   writeFileSync(temp+'/'+name+'.glb',decode(await page.evaluate(n=>window.model(n),name)))
   const rows=[]
   for(const t of [-1,0,.5,1])rows.push({input:await sharp(await frame({name,t,still:t<0,width:800})).resize(400,225).png().toBuffer(),left:0,top:rows.length*225})
   await sharp({create:{width:400,height:900,channels:3,background:'#fff'}}).composite(rows).png().toFile('storage/app/'+name+'.png')
   continue
 }
 for(let i=0;i<120;i++){
    let jpg=await frame({name,t:i/119})
    if(name==='lente'){
      const t=i/119
      const blurred=await sharp(jpg).blur(2.8).raw().toBuffer()
      const pixels=await sharp(jpg).raw().toBuffer()
      for(let k=0;k<pixels.length;k+=3){
        const r=Math.hypot((k/3)%1280-640,Math.floor(k/3840)-360)
        const a=Math.min(1,Math.max(0,1-r/230)*(1-t)**4+Math.max(0,r/350-.43)*t*1.5)
        for(let c=k;c<k+3;c++)pixels[c]=pixels[c]*(1-a)+blurred[c]*a
      }
      jpg=await sharp(pixels,{raw:{width:1280,height:720,channels:3}}).jpeg({quality:96}).toBuffer()
    }
    writeFileSync(temp+'/'+clip+i+'.jpg',jpg)
    if(i%30===0) console.log(clip,i)
 }
 execFileSync('ffmpeg',['-loglevel','error','-y','-framerate','24','-i',temp+'/'+clip+'%d.jpg','-an','-pix_fmt','yuv420p','-vcodec','libx264','-crf',name==='lente'?'20':'17','-g',name==='lente'?'12':'6','-movflags','+faststart',out+'/'+clip+'.mp4'])
}
}finally{await b.close()}
