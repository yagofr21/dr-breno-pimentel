import {chromium} from 'playwright'
import assert from 'node:assert/strict'
import sharp from 'sharp'
import {mkdirSync} from 'node:fs'
const base=new URL(process.env.SITE_BASE||'http://127.0.0.1:8000').origin
const browser=await chromium.launch({executablePath:process.env.CHROME_PATH})
const output=process.env.CAPTURE_DIR||'docs/capturas'
mkdirSync(output,{recursive:true})
const errors=[]
try {
 for(const width of [390,768,1440,1920]){
    const height=width===390?844:width===768?1024:width===1920?1080:900
    const p=await browser.newPage({viewport:{width,height},reducedMotion:width===768?'reduce':'no-preference'})
    p.setDefaultTimeout(3500)
    p.on('response',r=>{if(r.status()>=400)errors.push(r.url())})
    p.on('pageerror',e=>errors.push(e.message))
    p.on('console',e=>{if(e.type()==='error')errors.push(e.text())})
    for(const path of ['/','/tratamento-de-canal','/endodontia-microscopica','/contato']){
        const response=await p.goto(base+path)
        assert.equal(response.status(),200)
        await p.evaluate(()=>document.fonts.ready)
        for(const img of await p.locator('main img').all()){
            await img.scrollIntoViewIfNeeded()
            await img.evaluate(i=>{i.loading="eager";return Promise.race([i.decode(),new Promise((_,reject)=>setTimeout(()=>reject(Error(i.src)),5000))])})
        }
        await p.evaluate(()=>scrollTo(0,0))
        await p.waitForTimeout(120)
        assert.equal(await p.evaluate(()=>document.documentElement.scrollWidth),width,path+width)
        const file=output+'/'+(path.slice(1)||'home')+'-'+width+'.png'
        await p.screenshot({path:file,fullPage:true})
        if(path!=='/')continue
        await sharp(file).resize(320).png().toFile(output+'/full'+width+'.png')
        await sharp(await p.screenshot()).resize(Math.min(width,840)).png().toFile(output+'/top'+width+'.png')
        await p.keyboard.press('Tab')
        assert.ok(await p.locator('.skip:focus-visible').count())
        if(width<920){
            await p.locator('#toggle').focus()
            await p.keyboard.press('Enter')
            await p.keyboard.press('Tab')
            assert.ok(await p.locator('nav a:focus').count())
            await p.keyboard.press('Escape')
            assert.ok(await p.locator('nav').isHidden())
            await p.locator('#toggle').click()
            await p.locator('nav a[href="/#duvidas"]').click()
            assert.equal(p.url(),base+'/#duvidas')
        }
        await p.locator('.hero .cta').click()
        assert.ok(await p.locator('dialog').isVisible())
        await p.getByText('Estou com dor',{exact:true}).click()
        assert.ok(await p.locator('dialog details[open]').innerText().then(t=>t.includes('hoje?')))
        await p.keyboard.press('Escape')
        assert.ok(await p.locator('dialog').isHidden())
        assert.ok(await p.locator('.hero .cta:focus').count())
        if(width===390){
            await p.locator('#breno').scrollIntoViewIfNeeded()
            await p.locator('.fixed-contact').waitFor({state:'visible'})
        }
        await p.locator('.stage').scrollIntoViewIfNeeded()
        await p.waitForTimeout(120)
        assert.equal(await p.locator('.cinema').count(),width===768?0:1)
        if(width===768)assert.ok(await p.locator('video').evaluateAll(v=>v.every(f=>!f.currentSrc)))
        assert.ok((await p.locator('a[href*="maps/dir"]').getAttribute('href')).includes('Te%C3%B3filo'))
    }
    console.log(width,'ok')
    await p.close()
 }
 // Compare the first paint with the loaded title at Lighthouse's mobile width.
 const micro=await browser.newPage({viewport:{width:412,height:823},deviceScaleFactor:1.75})
 let releaseFonts
 const fontsReady=new Promise(resolve=>{releaseFonts=resolve})
 await micro.route('**/*.woff2',async route=>{await fontsReady;await route.continue()})
 await micro.goto(base+'/endodontia-microscopica',{waitUntil:'domcontentloaded'})
 const title=micro.locator('h1')
 const initialHeight=await title.evaluate(el=>el.offsetHeight)
 releaseFonts()
 await micro.evaluate(()=>document.fonts.ready)
 assert.equal(await title.evaluate(el=>el.offsetHeight),initialHeight,'Title height changed after font loading')
 const prism=micro.locator('.plate img')
 assert.equal(await prism.getAttribute('fetchpriority'),'high')
 assert.ok(await prism.evaluate(img=>img.currentSrc.endsWith('/prisma-880.webp') && img.naturalWidth>0))
 await micro.close()
 const plain=await browser.newPage({javaScriptEnabled:false,viewport:{width:390,height:844}})
 await plain.goto(base)
 for(const selector of ['nav','#demo','.reveal img'])assert.ok(await plain.locator(selector).isVisible())
 for(const path of ['/','/tratamento-de-canal','/endodontia-microscopica','/contato']){
    await plain.goto(base+path)
    assert.equal(await plain.locator('h1').count(),1)
    assert.ok(await plain.locator('a[href*="maps/dir"]').isVisible())
    if(path==='/'){
        for(const link of ['/tratamento-de-canal','/endodontia-microscopica'])
            assert.ok(await plain.locator('#breno a[href="'+link+'"]').isVisible())
    }else assert.ok(await plain.locator('.crumbs').isVisible())
 }
 const saver=await browser.newPage({viewport:{width:390,height:844}})
 await saver.addInitScript(()=>Object.defineProperty(navigator,'connection',{value:{saveData:true}}))
 const media=[]
 saver.on('request',r=>{if(r.url().endsWith('.mp4'))media.push(r.url())})
 await saver.goto(base+'/#microscopia')
 assert.ok(await saver.locator('.explanation').isVisible())
 assert.equal(await saver.locator('.cinema').count(),0)
 assert.deepEqual(media,[])
 assert.deepEqual(errors,[])
 console.log('JS off ok, console clear')
}finally{await browser.close()}
