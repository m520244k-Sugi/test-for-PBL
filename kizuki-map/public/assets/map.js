'use strict';
const map=L.map('map').setView([33.8392,132.7657],13);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; OpenStreetMap contributors'}).addTo(map);
const markers=L.layerGroup().addTo(map);
const searchInput=document.getElementById('search');
const categoryInput=document.getElementById('category');
const issueInput=document.getElementById('issue');
const severityInput=document.getElementById('severity');
const statusInput=document.getElementById('status');
const sortInput=document.getElementById('sort');
const results=document.getElementById('results');
const info=document.getElementById('map-status');
const resultTitle=document.getElementById('results-title');
const iconNames=['road_damage','sidewalk','streetlight','building_damage','fallen_tree','pest','flood','other'];
const labels={road_damage:'道路の破損',sidewalk:'歩道の破損',streetlight:'街灯の故障',building_damage:'建物の破損',fallen_tree:'倒木',pest:'害虫',flood:'浸水',other:'その他'};
const statuses={open:'未対応',in_progress:'対応中',resolved:'対応済'};
const severities={low:'低',medium:'中',high:'高'};
let posts=[];let here=null;let hereMarker=null;
function kmBetween(a,b,lat,lng){const r=x=>x*Math.PI/180;const dLat=r(lat-a),dLng=r(lng-b);const v=Math.sin(dLat/2)**2+Math.cos(r(a))*Math.cos(r(lat))*Math.sin(dLng/2)**2;return 6371*2*Math.asin(Math.min(1,Math.sqrt(v)));}
function makeEl(tag,cls,value){const el=document.createElement(tag);if(cls)el.className=cls;if(value!==undefined)el.textContent=String(value);return el;}
function safeType(t){return iconNames.includes(t)?t:'other';}
function pictogram(type){return `<svg class="issue-icon" viewBox="0 0 24 24" aria-hidden="true"><use href="/assets/pictograms.svg#${safeType(type)}"></use></svg>`;}
function markerIcon(p){
 const sev=['low','medium','high'].includes(p.severity)?p.severity:'medium';
 const status=['open','in_progress','resolved'].includes(p.status)?p.status:'open';
 const badge=status==='resolved'?'<span class="marker-check" aria-hidden="true">✓</span>':status==='in_progress'?'<span class="marker-working" aria-hidden="true">••</span>':'';
 const html=`<span class="marker-bubble severity-${sev} status-${status}" aria-label="${labels[safeType(p.issue_type)]}、${severities[sev]}、${statuses[status]}">${pictogram(p.issue_type)}${badge}</span>`;
 return L.divIcon({className:'kizuki-marker',html,iconSize:[52,60],iconAnchor:[26,57],popupAnchor:[0,-50]});
}
function showPost(p){
 const panel=makeEl('div','popup-content');panel.append(makeEl('strong','',p.title));
 panel.append(makeEl('p','',`${labels[safeType(p.issue_type)]} / ${statuses[p.status]} / 👍 ${p.like_count}`));
 if(p.image_path){const img=makeEl('img','popup-image');img.src=p.image_path;img.alt='投稿写真';panel.append(img);}
 panel.append(makeEl('p','',p.body.length>110?p.body.slice(0,110)+'…':p.body));
 const a=makeEl('a','','詳細・いいね・保存');a.href='/detail.php?id='+encodeURIComponent(p.id);panel.append(a);return panel;
}
function rerender(){
 const query=searchInput.value.trim().toLocaleLowerCase('ja-JP');
 const filtered=posts.filter(p=>(!categoryInput.value||p.category===categoryInput.value)&&
  (!issueInput.value||p.issue_type===issueInput.value)&&(!severityInput.value||p.severity===severityInput.value)&&
  (!statusInput.value||p.status===statusInput.value)&&(!query||`${p.title} ${p.body} ${p.location_name}`.toLocaleLowerCase('ja-JP').includes(query)));
 if(sortInput.value==='near'&&here)filtered.sort((a,b)=>kmBetween(here[0],here[1],Number(a.latitude),Number(a.longitude))-kmBetween(here[0],here[1],Number(b.latitude),Number(b.longitude)));
 else filtered.sort((a,b)=>Number(b.id)-Number(a.id));
 if(sortInput.value==='near'&&!here) info.textContent='近い順には位置情報を取得してください（未取得のため新しい順）。';
 markers.clearLayers();results.replaceChildren();resultTitle.textContent=`検索結果 ${filtered.length}件`;
 for(const p of filtered){
  const lat=Number(p.latitude),lng=Number(p.longitude);
  if(!Number.isFinite(lat)||!Number.isFinite(lng))continue;
  L.marker([lat,lng],{icon:markerIcon(p),title:`${labels[safeType(p.issue_type)]}: ${p.title}`}).bindPopup(showPost(p)).addTo(markers);
  const link=makeEl('a','result-card');link.href='/detail.php?id='+encodeURIComponent(p.id);
  const heading=makeEl('span','result-heading');const tile=makeEl('span',`type-tile severity-${p.severity} status-${p.status}`);
  tile.innerHTML=pictogram(p.issue_type);heading.append(tile,makeEl('strong','',p.title));link.append(heading);
  let meta=`${labels[safeType(p.issue_type)]} / ${statuses[p.status]} / ${p.location_name}`;
  if(here){const distance=kmBetween(here[0],here[1],lat,lng);meta+=` / 直線距離 約${distance<1?Math.round(distance*1000)+'m':distance.toFixed(1)+'km'}`;}
  link.append(makeEl('span','muted small',meta));results.append(link);
 }
}
for(const c of [searchInput,categoryInput,issueInput,severityInput,statusInput,sortInput])c.addEventListener('input',rerender);
document.getElementById('geolocate').addEventListener('click',()=>{
 if(!navigator.geolocation){info.textContent='この端末では位置情報を利用できません。';return;}
 info.textContent='現在地を取得中...';
 navigator.geolocation.getCurrentPosition(pos=>{
  here=[pos.coords.latitude,pos.coords.longitude];map.setView(here,15);
  if(hereMarker)hereMarker.setLatLng(here);else hereMarker=L.circleMarker(here,{radius:9,color:'#2261ca',fillOpacity:.5}).addTo(map).bindPopup('現在地');
  info.textContent='位置情報を取得しました。距離は端末内で計算します。';rerender();
 },()=>{info.textContent='位置情報を取得できません。許可とHTTPSを確認してください。';});
});
fetch('/api/posts.php',{credentials:'same-origin'}).then(r=>{if(!r.ok)throw Error('読み込みエラー');return r.json();}).then(data=>{posts=data.posts;info.textContent='ピクトグラムを押すと内容を表示します。';rerender();}).catch(()=>{info.textContent='投稿を取得できませんでした。';});
