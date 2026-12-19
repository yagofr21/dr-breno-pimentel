import sharp from 'sharp'
import {mkdirSync} from 'node:fs'
mkdirSync('public/images',{recursive:true})
for(const id of [9364,9355,9373,9540]){
 const photo=sharp('../briefing-breno/fotos/BCLH'+id+'.jpg.webp')
 const max=id===9355?2048:1365
 for(const w of [480,880,max]) await photo.clone().resize(w).webp({quality:87}).toFile('public/images/'+id+'-'+w+'.webp')
}
