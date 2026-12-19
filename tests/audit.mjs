import {chromium} from 'playwright'
import lighthouse from 'lighthouse'
import {writeFileSync} from 'node:fs'
const browser=await chromium.launch({executablePath:process.env.CHROME_PATH,args:['--remote-debugging-port=9339']})
try{
 const {lhr,report}=await lighthouse('http://127.0.0.1:8000/',{port:9339,output:'html',logLevel:'error',onlyCategories:['performance','accessibility','best-practices','seo']})
 writeFileSync('storage/app/lighthouse.html',report)
 if(lhr.runtimeError)throw Error(lhr.runtimeError.message)
 console.log(Object.values(lhr.categories).map(x=>[x.id,x.score]),['largest-contentful-paint','cumulative-layout-shift','total-blocking-time'].map(k=>lhr.audits[k].displayValue),Object.values(lhr.audits).filter(x=>x.score===0).map(x=>x.id))
}finally{await browser.close()}
