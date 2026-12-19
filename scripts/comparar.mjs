import sharp from 'sharp'
const dir='docs/capturas/v2'
for(const [width,height] of [[390,844],[768,1024],[1440,900],[1920,1080]]){
 const after=dir+'/depois/'+width
 const files=[dir+'/antes/'+width+'.png',after+'/abertura.png',after+'/inicio.png',after+'/meio.png',after+'/fim.png']
 const w=Math.min(width,920),h=Math.round(w*height/width)
 const slices=await Promise.all(files.map(async f=>sharp(f).extract({top:0,left:0,width,height}).resize(w,h).png().toBuffer()))
 const combine=async (list,name)=>{
  await sharp({create:{width:w*list.length,height:h,channels:3,background:'#ffffff'}}).composite(list.map((input,i)=>({input,top:0,left:i*w}))).jpeg({quality:94}).toFile(dir+'/'+name+'-'+width+'.jpg')
 }
 await combine(slices.slice(0,2),'comparativo')
 await combine(slices.slice(2),'sequencia')
}
