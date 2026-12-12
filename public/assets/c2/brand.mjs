/* Marca opt-in. Mantém o tema sob autoridade do produto. */
const root=document.documentElement;
function applyBrand(){
 for(const img of document.querySelectorAll("img[data-tl-brand]")){
  const dark=root.dataset.theme==="dark"&&img.dataset.tlBrand!=="paper";
  const url=new URL(dark?"./brand/logo-technolife-dark.svg":"./brand/logo-technolife.webp",import.meta.url).href;
  if(img.src!==url)img.src=url;
 }
}
if(root.classList.contains("tl-ds")){
 new MutationObserver(applyBrand).observe(root,{attributes:true,attributeFilter:["data-theme"]});
 applyBrand();
}
export {applyBrand};
