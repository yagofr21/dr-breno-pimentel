import {chromium} from 'playwright'
import {localPort} from './local-port.mjs'
import lighthouse from 'lighthouse'
import {mkdirSync, mkdtempSync, writeFileSync} from 'node:fs'
import {join} from 'node:path'
import {execFileSync} from 'node:child_process'

const origin = new URL(process.env.SITE_BASE || 'http://127.0.0.1:8000').origin
const root = process.env.REPORT_DIR || 'storage/app/regressions'
mkdirSync(root,{recursive:true})
const output = mkdtempSync(join(root,'lighthouse-'))
const routes = ['/', '/tratamento-de-canal', '/endodontia-microscopica', '/contato']
const port = await localPort()
const browser = await chromium.launch({
    executablePath:process.env.CHROME_PATH,
    args:['--remote-debugging-port='+port]
})
try {
    const summary = {
        scope:'Laboratório móvel, sem dados de campo', origin, date:new Date().toISOString(),
        revision:execFileSync('git',['rev-parse','HEAD'],{encoding:'utf8'}).trim(),
        node:process.version, chromium:browser.version(), platform:process.platform, routes:{}
    }
    console.log('Lighthouse:',output)
    for (const route of routes) {
        const folder = join(output,route.slice(1)||'home')
        mkdirSync(folder)
        const samples = []
        for (let run=1; run<=3; run++) {
            const {lhr,report} = await lighthouse(origin+route,{
                port,output:'html',logLevel:'error',
                onlyCategories:['performance','accessibility','best-practices','seo']
            })
            writeFileSync(join(folder,run+'.html'),report)
            if (lhr.runtimeError) throw Error(lhr.runtimeError.message)
            if (lhr.finalDisplayedUrl !== origin+route) throw Error('Redirecionamento inesperado em '+route)
            const {formFactor,screenEmulation,throttlingMethod,throttling} = lhr.configSettings
            summary.conditions = {lighthouse:lhr.lighthouseVersion,formFactor,screenEmulation,throttlingMethod,throttling}
            const sample = {
                lcpMs:lhr.audits['largest-contentful-paint'].numericValue,
                cls:lhr.audits['cumulative-layout-shift'].numericValue,
                tbtMs:lhr.audits['total-blocking-time'].numericValue,
                accessibility:lhr.categories.accessibility.score,
                performance:lhr.categories.performance.score,
                seo:lhr.categories.seo.score
            }
            if (!Object.values(sample).every(Number.isFinite)) throw Error('Métrica ausente em '+route)
            samples.push(sample)
            console.log(route,run+'/3')
        }
        const median = Object.fromEntries(Object.keys(samples[0]).map(key=>
            [key,samples.map(row=>row[key]).sort((a,b)=>a-b)[1]]
        ))
        summary.routes[route] = {samples,median}
        writeFileSync(join(output,'summary.json'),JSON.stringify(summary,null,2)+'\n')
        console.log(route,median)
        if (median.lcpMs>2500 || median.cls>0.1 || median.tbtMs>200 || median.accessibility<1) {
            console.warn('Revisar métricas de laboratório em '+route)
        }
    }
} finally {
    await browser.close()
}
