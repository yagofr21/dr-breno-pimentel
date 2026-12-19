import * as T from 'three'
import {MarchingCubes} from 'three/addons/objects/MarchingCubes.js'
import {GLTFExporter} from 'three/addons/exporters/GLTFExporter.js'

const renderer=new T.WebGLRenderer({antialias:true,preserveDrawingBuffer:true})
const scene=new T.Scene(), camera=new T.PerspectiveCamera(32,16/9,.05,50)
renderer.toneMapping=T.ACESFilmicToneMapping
renderer.toneMappingExposure=1.04
const porcelain=new T.Group(), objective=new T.Group()
scene.add(porcelain,objective)
const {PI,abs,max,min,hypot,exp,cos,sin}=Math
// Soft union of rounded superellipsoids. A porcelain sculpture with a fluted crown.
function sculpture(){
 const N=94, mat=new T.MeshPhysicalMaterial({color:0xffebcd,roughness:.29,clearcoat:.38,clearcoatRoughness:.19})
 mat.onBeforeCompile=s=>{
    s.uniforms.progress=progress
    s.fragmentShader='uniform float progress;\n'+s.fragmentShader.replace('#include <opaque_fragment>',`
      vec2 p=vViewPosition.xy;
      float streak=abs(p.x-.32*p.y-1.3+1.3*smoothstep(.12,.91,progress));
      float distanceToLight=mix(streak,length(p),smoothstep(.69,.96,progress));
      outgoingLight+=vec3(1.,.895,.59)*(exp(-distanceToLight*18.)*.8+exp(-distanceToLight*85.)*5.)*smoothstep(.05,.5,progress);
      outgoingLight*=1.-smoothstep(.85,1.,progress)*smoothstep(.008,.36,distanceToLight)*.92;
      #include <opaque_fragment>`)
 }
 const iso=new MarchingCubes(N,mat,false,false,125000)
 iso.isolation=0
 const smooth=(a,b,k)=>min(a,b)-max(k-abs(a-b),0)**2/(4*k)
 for(let k=0;k<N;k++)for(let j=0;j<N;j++)for(let i=0;i<N;i++){
    const x=i*2/N-1,y=j*2/N-1,z=k*2/N-1
    const w=1+.13*y
    let d=((x/(.664*w))**4+((y-.316)/.344)**4+(z/(.567*w))**4)**.25-1
    d*=.48
    for(const a of [-1,1]){
      for(const b of [-1,1]){
        const lobe=hypot((x-a*.328)/.354,(y-.504-a*b*.045)/.303,(z-b*.255)/.324)-1
        d=smooth(d,lobe*.31,.155)
      }
      const t=min(1,max(0,(-y-.02)/.814))
      const root=hypot(x-a*(.305+.143*t+.055*sin(PI*t)),(y+.814*t+.02)*.78,(z-a*.067*t)/(1.36-.24*t))-(.32-.231*t)
      d=smooth(d,root,.24)
    }
    iso.field[i+j*N+k*N*N]=-d
 }
 iso.update()
 const geo=new T.BufferGeometry()
 for(const key of ['position','normal'])geo.setAttribute(key,new T.BufferAttribute(iso.geometry.attributes[key].array.slice(0,3*iso.count),3))
 geo.normalizeNormals()
 porcelain.add(new T.Mesh(geo,mat))
}
sculpture()
const metal=(color,roughness=.24)=>new T.MeshStandardMaterial({color,metalness:.91,roughness})
const steel=metal(0x545b5a),brass=metal(0xe2b783,.2),black=metal(0x232b2e,.32),silver=metal(0xbfc4c0,.19)
function ring(r,width,z,depth,m,bevel=.006){
 const q=r-width,b=min(bevel,width/3)
 const path=[[q,z-depth],[r,z-depth],[r,z-b],[r-b,z],[q+b,z],[q,z-b],[q,z-depth]]
 const mesh=new T.Mesh(new T.LatheGeometry(path.map(([x,y])=>new T.Vector2(x,y)),240),m)
 mesh.rotation.x=PI/2;objective.add(mesh)
}
ring(1.1,.24,-.082,1,black)
ring(1.07,.18,.01,.16,steel,.02)
ring(1.038,.137,.018,.032,black)
ring(1.082,.013,-.014,.021,brass)
ring(.91,.022,.014,.08,silver)
ring(.892,.05,-.01,.19,black)
for(let i=0;i<15;i++)ring(.855-i*.014,.016,-.038-i*.012,.048,i===1?brass:steel,.003)
ring(.652,.056,-.206,.06,black)
ring(.61,.008,-.2,.04,brass)
for(let i=0;i<160;i++){
 const a=i*2*PI/160,long=i%5===0
 const tick=new T.Mesh(new T.BoxGeometry(long?.005:.003,long?.067:.026,.002),long?brass:silver)
 tick.position.set(-.973*sin(a),.973*cos(a),.019)
 tick.rotation.z=a;objective.add(tick)
}
const lens=new T.Mesh(new T.SphereGeometry(.627,128,80),new T.MeshPhysicalMaterial({color:0x0c4b47,metalness:.78,roughness:.095,clearcoat:1,clearcoatRoughness:.075,iridescence:.53}))
lens.scale.z=.42;lens.position.z=-.363;objective.add(lens)
// An optical coating and internal reflections, evaluated in camera space on the glass.
lens.material.onBeforeCompile=s=>{
 s.uniforms.progress=progress
 s.fragmentShader='uniform float progress;\n'+s.fragmentShader.replace('#include <opaque_fragment>',`
  vec2 uvp=normal.xy;
  float r=length(uvp);
  float phase=progress*.32;
  outgoingLight *= 0.25+smoothstep(.06,.66,r);
  outgoingLight += vec3(.025,.17,.129)*exp(-abs(r-.33)*25.)*(.6+normal.x);
  outgoingLight += vec3(.08,.18,.28)*exp(-abs(r-.215)*110.)*max(.0,normal.y+.27);
  outgoingLight += vec3(.14,.6,.4)*pow(max(0.,1.-length(uvp+vec2(.13-phase*.32,.08-phase*.25))*6.),5.);
  outgoingLight += vec3(1.,.84,.48)*exp(-length(uvp)*85.)*pow(progress,6.)*10.;
  #include <opaque_fragment>`)
}
const progress={value:0}
// Studio strip lights reflected by the metal and glaze.
const hdr=new Float32Array(512*256*4)
for(let j=0;j<256;j++)for(let i=0;i<512;i++){
 const x=i/512,y=j/256
 let v=.018+.04*y
 for(const [cx,cy,w,h,power] of [[.54,.66,.021,.2,4],[.85,.61,.042,.13,2],[.17,.53,.03,.25,3],[.39,.83,.18,.037,3],[.74,.73,.09,.01,4]]){
   v+=power*exp(-(((x-cx)/w)**8+((y-cy)/h)**8))
 }
 hdr.set([v*(x>.7?1:.73),v,v*(x>.7?.78:.96),1],(j*512+i)*4)
}
const map=new T.DataTexture(hdr,512,256,T.RGBAFormat,T.FloatType)
map.mapping=T.EquirectangularReflectionMapping;map.needsUpdate=true;scene.environment=map
function light(c,p,x,y,z){
 const l=new T.DirectionalLight(c,p);l.position.set(x,y,z);scene.add(l);return l
}
light(0xffecd0,2.35,-4,6,2)
light(0xffcc87,3,3,2,-3)
const strip=light(0xd7fff7,1,-3,1,2)
const bg=new T.Mesh(new T.PlaneGeometry(2,2),new T.ShaderMaterial({
 depthWrite:false,depthTest:false,uniforms:{progress,isTooth:{value:1}},
 vertexShader:'varying vec2 q;void main(){q=position.xy;gl_Position=vec4(position.xy,1.,1.);}',
 fragmentShader:`varying vec2 q;uniform float progress,isTooth;
 void main(){
 vec2 p=q*vec2(1.77,1.);
 vec3 base=vec3(.018,.056,.052)+vec3(.08,.21,.17)*exp(-length(p-vec2(-.55,.18))*1.7);
 base+=vec3(.12,.11,.07)*exp(-abs(p.y-.25*p.x+.24)*9.)*isTooth*.42;
 base*=1.-.86*exp(-pow(p.x*2.,2.)-pow((p.y+.76)*14.,2.))*isTooth;
 gl_FragColor=vec4(base,1.);
 }`
}))
bg.renderOrder=-1;bg.frustumCulled=false;scene.add(bg)
window.model=async name=>{
 const group=name==='molar'?porcelain:objective
 const data=await new GLTFExporter().parseAsync(group,{binary:true})
 return await new Promise(ok=>{const r=new FileReader();r.onload=()=>ok(r.result);r.readAsDataURL(new Blob([data]))})
}
window.draw=({name,t,still=false,width=1280})=>{
 const tooth=name==='molar',u=t*t*(3-2*t)
 renderer.setSize(width,width*9/16)
 porcelain.visible=tooth;objective.visible=!tooth
 bg.material.uniforms.isTooth.value=Number(tooth)
 progress.value=still?.36:u
 scene.environmentRotation.y=still?-.29:u*1.23
 strip.position.x=-4+u*9
 porcelain.rotation.set(.13,still?-.64:.04+u*25*PI/180,still?.04:-.08)
 objective.rotation.set(still?.085:.05*(1-u),still?-.26:-.17*(1-u),-.23)
 camera.position.set(tooth?(still?-.5:.59-.95*u):0,tooth?(still?1.32:.85-.55*u):0,tooth?(still?4.1:4.48-.46*u):(still?3.4:5.28-u*3.66))
 camera.lookAt(0,0,0)
 camera.setViewOffset(width,width*9/16,still?(tooth?.035:-.17)*width:0,0,width,width*9/16)
 renderer.render(scene,camera)
 return renderer.domElement.toDataURL('image/jpeg',.967)
}
