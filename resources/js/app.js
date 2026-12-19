const menu = document.querySelector('#toggle')
const links = document.querySelector('#links')
function expand(open) {
    menu.setAttribute('aria-expanded', String(open))
    links.classList.toggle('opened',open)
}
menu.hidden=false
menu.onclick=()=>expand(!links.classList.contains('opened'))
links.onclick=e=>{if(e.target.closest('a')) expand(false)}
document.addEventListener('keydown',e=>{
    if(e.key==='Escape' && links.classList.contains('opened')){
        expand(false)
        menu.focus()
    }
})
const demo=document.querySelector('#demo')
if(demo){
    const dialog=document.createElement('dialog')
    dialog.setAttribute('aria-labelledby','demoTitle')
    dialog.append(demo)
    document.body.append(dialog)
    const close=demo.querySelector('button')
    close.hidden=false
    close.onclick=()=>dialog.close()
    for(const link of document.querySelectorAll('[data-demo]')){
        link.onclick=e=>{
            e.preventDefault()
            demo.querySelectorAll('details')[link.dataset.demo].open=true
            dialog.showModal()
        }
    }
    dialog.onclose=()=>{if(document.activeElement===document.body && menu.offsetWidth) menu.focus()}
}
const copy=document.querySelector('#copy')
copy.hidden=false
copy.onclick=async()=>{
    const address=document.querySelector('#address')
    try {
        await navigator.clipboard.writeText(address.textContent)
        copy.textContent='Endereço copiado'
    } catch {
        window.getSelection().selectAllChildren(address)
        copy.textContent='Use a opção Copiar'
    }
}
const section=document.querySelector('.dark')
if(section && !matchMedia('(prefers-reduced-motion: reduce), (prefers-reduced-data: reduce)').matches &&
   !navigator.connection?.saveData && (navigator.deviceMemory??8)>2 && (navigator.hardwareConcurrency??8)>2){
    const scope=section.querySelector('.scope')
    const frame=()=>{
        const rect=scope.getBoundingClientRect()
        const p=Math.min(1,Math.max(0,(innerHeight-rect.top)/(Math.min(rect.height,innerHeight)*.78)))
        section.style.setProperty('--p',p)
    }
    const observer=new IntersectionObserver(([entry])=>{
        if(entry.isIntersecting){
            frame()
            section.classList.add('motion')
            window.addEventListener('scroll',frame,{passive:true})
        } else window.removeEventListener('scroll',frame)
    })
    observer.observe(scope)
}
const fixed=document.querySelector('.fixed-contact')
const inline=[...document.querySelectorAll('main .cta')]
const visible=new Set()
const track=new IntersectionObserver(entries=>{
    for(const entry of entries){
        if(entry.isIntersecting) visible.add(entry.target)
        else visible.delete(entry.target)
    }
    fixed.classList.toggle('visible', !visible.size)
})
inline.forEach(link=>track.observe(link))
