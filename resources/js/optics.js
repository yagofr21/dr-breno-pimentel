// Scrub only the visible film. Keep a single outstanding seek per decoder.
export function mountStory(section){
    const stage=section.querySelector('.stage')
    const films=[...section.querySelectorAll('video')]
    const pause=section.querySelector('#pause')
    const jump=section.querySelector('#jump')
    const more=stage.querySelector('.more')
    const reduced=matchMedia('(prefers-reduced-motion: reduce), (prefers-reduced-data: reduce)')
    const clamp=x=>Math.min(1,Math.max(0,x))
    let active=false,paused=false,queued=false,failed=false
    function request(){
        if(active&&!queued&&!paused){
            queued=true
            requestAnimationFrame(paint)
        }
    }
    async function seek(v,t){
        if(!v.hasAttribute('src')){
            // PHP's development server may ignore byte ranges. Small local blobs remain seekable.
            if(v.dataset.loading)return
            v.dataset.loading='true'
            v.poster=v.dataset.poster
            try {
                const response=await fetch(v.dataset.film)
                if(!response.ok)throw new Error('Film unavailable')
                v.preload='auto'
                v.src=URL.createObjectURL(await response.blob())
                v.load()
            } catch {
                failed=true
                configure()
            }
            return
        }
        const target=Math.min(t,v.duration-.05)
        if(!v.seeking && Math.abs(v.currentTime-target)>.025)v.currentTime=target
    }
    function paint(){
        queued=false
        if(!active||paused||!section.classList.contains('cinema'))return
        const box=section.getBoundingClientRect()
        const p=clamp(-box.top/(box.height-stage.offsetHeight))
        const open=clamp((p-.70)/.24)
        stage.style.setProperty('--p',p)
        stage.style.setProperty('--mix',clamp((p-.31)/.075))
        stage.style.setProperty('--iris',open*open*(3-2*open))
        section.classList.toggle('arrived',p>.83)
        more.tabIndex=p>.83?0:-1
        if(box.top>=innerHeight-16||box.bottom<=0)return
        if(p<.4)seek(films[0],5*clamp(p/.34))
        if(p>.22)seek(films[1],5*clamp((p-.36)/.37))
    }
    function configure(){
        const enable=!failed&&!reduced.matches&&!navigator.connection?.saveData &&
            (navigator.deviceMemory??8)>2 && (navigator.hardwareConcurrency??8)>2 &&
            !!films[0].canPlayType('video/mp4; codecs="avc1.42E01E"')
        section.classList.toggle('cinema',enable)
        pause.hidden=jump.hidden=!enable
        if(!enable)more.tabIndex=0
        request()
    }
    for(const film of films){
        for(const e of ['loadedmetadata','loadeddata','seeked'])film.addEventListener(e,request)
        film.addEventListener('loadeddata',()=>film.removeAttribute('poster'),{once:true})
        film.onerror=()=>{failed=true;configure()}
    }
    pause.onclick=()=>{
        paused=!paused
        pause.textContent=paused?'Retomar':'Pausar'
        if(!paused)request()
    }
    function finish(){
        if(paused)pause.click()
        request()
    }
    // Keep the fragment's scroll position but start keyboard navigation at the story.
    section.querySelector('#microscopia').addEventListener('focus',()=>{
        stage.querySelector('#chapter-title').focus({preventScroll:true})
    })
    jump.addEventListener('click',finish)
    window.addEventListener('hashchange',finish)
    reduced.addEventListener('change',configure)
    configure()
    new IntersectionObserver(([entry])=>{
        active=entry.isIntersecting
        if(active)request()
    }).observe(section)
    window.addEventListener('scroll',request,{passive:true})
    window.addEventListener('resize',request)
}
