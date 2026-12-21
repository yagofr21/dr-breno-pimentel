import assert from 'node:assert/strict'
import {chromium} from 'playwright'

const origin = new URL(process.env.SITE_BASE || 'http://127.0.0.1:8000').origin
const paths = ['/', '/tratamento-de-canal', '/endodontia-microscopica', '/contato', '/robots.txt', '/sitemap.xml']
const browser = await chromium.launch({executablePath:process.env.CHROME_PATH})
const failures = []
try {
    for (const path of paths) {
        const context = await browser.newContext({serviceWorkers:'block'})
        const page = await context.newPage()
        const thirdParties = new Set()
        const cookieChecks = []
        const violations = []
        const html = !path.endsWith('.txt') && !path.endsWith('.xml')
        page.setDefaultTimeout(10000)
        page.on('response', response => {
            cookieChecks.push(response.headerValues('set-cookie').then(values => values.length))
        })
        await page.addInitScript(() => {
            window.policyViolations = []
            document.addEventListener('securitypolicyviolation', event => {
                window.policyViolations.push(event.effectiveDirective)
            })
        })
        await context.route('**/*', async route => {
            const request = route.request()
            const url = new URL(request.url())
            if (url.origin !== origin) {
                thirdParties.add(url.origin)
                return route.abort()
            }
            if (url.pathname === '/__privacy-report') {
                violations.push('CSP')
                return route.fulfill({status:204})
            }
            if (!html || !request.isNavigationRequest()) return route.continue()
            // Test only. Intercept reports locally without recording their contents.
            const response = await route.fetch({maxRedirects:0})
            const policy = "default-src 'self'; media-src 'self' blob:; object-src 'none'; base-uri 'self'; report-uri /__privacy-report"
            await route.fulfill({response, headers:{...response.headers(), 'content-security-policy-report-only':policy}})
        })
        try {
            const response = await page.goto(origin+path, {waitUntil:'networkidle'})
            assert.equal(response.status(), 200)
            const headers = response.headers()
            if (html) {
                assert.equal(await page.locator('#browser-logger-active').count(), 0, 'Use BOOST_BROWSER_LOGS_WATCHER=false')
                assert.ok(await page.evaluate(async () => {
                    await document.fonts.ready
                    return [...document.fonts].some(font => font.status === 'loaded')
                }), 'Fontes')
                assert.ok(await page.locator('script[type="application/ld+json"]').evaluate(el =>
                    JSON.parse(el.textContent)['@graph'].some(item => item['@type'] === 'WebPage')
                ), 'JSON-LD')
                assert.ok(await page.locator('a[href^="https://www.google.com/maps/"]').count(), 'Maps')
                if (path === '/') {
                    await page.locator('#tratamento').scrollIntoViewIfNeeded()
                    for (const [index,progress] of [[0,0],[1,0.55]]) {
                        await page.locator('#tratamento').evaluate((el,p) => {
                            scrollTo(0,el.offsetTop+p*(el.offsetHeight-el.querySelector('.stage').offsetHeight))
                        }, progress)
                        await page.waitForFunction(i => {
                            const film = document.querySelectorAll('video')[i]
                            return film.currentSrc.startsWith('blob:') && film.readyState >= 2
                        },index)
                    }
                }
                violations.push(...await page.evaluate(()=>window.policyViolations))
            }
            const stored = await context.cookies()
            console.log(path, {cookies:stored.length, external:[...thirdParties], nosniff:headers['x-content-type-options'], referrer:headers['referrer-policy']})
            assert.equal(stored.length,0)
            assert.ok((await Promise.all(cookieChecks)).every(count => count === 0), 'Set-Cookie')
            assert.equal(thirdParties.size,0)
            assert.equal(headers['x-content-type-options'],'nosniff')
            assert.equal(headers['referrer-policy'],'no-referrer')
            assert.equal(violations.length,0,'CSP: '+violations.join(', '))
        } catch (error) {
            failures.push(path+' '+error.message.split('\n')[0])
        } finally {
            await context.close()
        }
    }
    assert.deepEqual(failures,[])
} finally {
    await browser.close()
}
