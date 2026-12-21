import {spawn} from 'node:child_process'
import {randomBytes} from 'node:crypto'
import {existsSync,mkdirSync,mkdtempSync} from 'node:fs'
import {join,resolve} from 'node:path'
import {once} from 'node:events'
import {setTimeout as delay} from 'node:timers/promises'
import {localPort} from '../tests/local-port.mjs'

if (existsSync('public/hot')) throw Error('Pare o servidor Vite antes de verificar a prévia.')
const root = resolve(process.env.REPORT_DIR || 'storage/app/regressions')
mkdirSync(root,{recursive:true})
const output = mkdtempSync(join(root,'run-'))
const port = await localPort()
const origin = 'http://127.0.0.1:'+port
const env = {
    ...process.env, APP_ENV:'testing', APP_DEBUG:'false', APP_URL:origin,
    APP_KEY:'base64:'+randomBytes(32).toString('base64'),
    APP_CONFIG_CACHE:join(output,'config.php'), APP_ROUTES_CACHE:join(output,'routes.php'),
    SITE_BASE:origin, SITE_INDEXABLE:'false', WHATSAPP_NUMBER:'false', CLINICORP_BOOKING_URL:'',
    BOOST_BROWSER_LOGS_WATCHER:'false', OPENSPEC_TELEMETRY:'0',
    REPORT_DIR:output, CAPTURE_DIR:join(output,'captures')
}
console.log('Relatórios:',output)
let child,server
for (const signal of ['SIGTERM','SIGINT']) {
    process.once(signal,()=>{
        child?.kill()
        server?.kill()
        process.exitCode=1
    })
}
async function run(command,...args) {
    console.log('>',command,...args)
    child=spawn(command,args,{env,stdio:'inherit'})
    const [code]=await once(child,'close')
    child=null
    if (code!==0 || process.exitCode) throw Error('Falha em '+[command,...args].join(' '))
}

await run('npm','run','build')
await run('php','artisan','test')
await run('openspec','validate','--all','--strict')
await run('php','artisan','seo:audit')
try {
    server=spawn('php',['-S','127.0.0.1:'+port,'../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php'],{
        cwd:'public',env,stdio:['ignore','ignore','pipe']
    })
    let logs=''
    server.stderr.on('data',data=>{logs=(logs+data).slice(-4096)})
    for (let attempt=0; !logs.includes('started'); attempt++) {
        if (server.exitCode!==null || server.signalCode || attempt>=100) throw Error('Servidor indisponível. '+logs)
        await delay(50)
    }
    console.log('Prévia:',origin)
    const response=await fetch(origin,{signal:AbortSignal.timeout(10000)})
    if (!response.ok || !(await response.text()).includes('noindex,nofollow')) throw Error('Prévia sem proteção de indexação')
    for (const suite of ['browser','story','privacy','audit']) {
        await run(process.execPath,'tests/'+suite+'.mjs')
    }
} finally {
    if (server && server.exitCode===null && !server.signalCode) {
        server.kill()
        await once(server,'close')
    }
}
console.log('Verificação concluída:',output)
