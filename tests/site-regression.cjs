const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');

const source = fs.readFileSync(path.join(__dirname,'../assets/js/site.js'),'utf8');
let passed = 0;

function test(name, fn) {
  try {
    fn();
    passed++;
    console.log('PASS  '+name);
  } catch (error) {
    console.error('FAIL  '+name+' — '+error.message);
    process.exitCode=1;
  }
}

class Events {
  constructor(){this.handlers=new Map();}
  addEventListener(type,fn){if(!this.handlers.has(type))this.handlers.set(type,new Set());this.handlers.get(type).add(fn);}
  removeEventListener(type,fn){this.handlers.get(type)?.delete(fn);}
  dispatch(type,props={}){
    const event={type,target:this,defaultPrevented:false,preventDefault(){this.defaultPrevented=true;},...props};
    for(const fn of [...(this.handlers.get(type)||[])])fn(event);
    return event;
  }
}
class Element extends Events {
  constructor(doc, dataset={}, text=''){
    super();
    this.doc=doc;this.dataset=dataset;this.textContent=text;this.value='';this.disabled=false;this.attrs=new Map();this.classes=new Set();
    this.classList={
      toggle:(key,force)=>{const on=force===undefined?!this.classes.has(key):force;if(on)this.classes.add(key);else this.classes.delete(key);return on;},
      add:key=>this.classes.add(key),
      remove:key=>this.classes.delete(key),
      contains:key=>this.classes.has(key)
    };
    this.matches=new Map();
  }
  setAttribute(k,v){this.attrs.set(k,String(v));}
  getAttribute(k){return this.attrs.get(k)??null;}
  removeAttribute(k){this.attrs.delete(k);}
  querySelectorAll(q){return this.matches.get(q)||[];}
  querySelector(q){return this.querySelectorAll(q)[0]||null;}
  focus(){this.doc.activeElement=this;}
  contains(el){return el===this||Array.from(this.matches.values()).flat().includes(el);}
  remove(){this.removed=true;}
  click(){if(!this.disabled)this.dispatch('click');}
}
function page({storage=new Map(),form=true,modal=false,blockedStorage=false,estimator=true,contact=false,code=source,rates={USD:130.14,GBP:170.82,EUR:142.89,ZAR:7.48}}={}){
  const document=new Events();
  const window=new Events();
  const e=(data,text)=>new Element(document,data,text);
  const root=e({}), menu=e({}), nav=e({}), estimate=e({},'$400 – $500');
  const currency=['USD','GBP','EUR','ZAR'].map(currency=>e({currency}));
  const types=['website','commerce','redesign','mobile','seo','unsure'].map(type=>e({type}));
  const pages=['0','15000','30000'].map(pages=>e({pages}));
  const addons=[['copywriting','18000'],['seo','12000'],['marketing','18000']].map(([addonKey,addon])=>e({addonKey,addon}));
  const typeSelect=e(), currencySelect=e(), estimateField=e(), pageRangeField=e(), addonsField=e();
  const projectForm=e(), submit=e(contact?{loadingText:'Sending your message…'}:{},contact?'Send my message':'Send my project brief');
  projectForm.checkValidity=()=>!projectForm.invalid;
  projectForm.matches.set('[data-project-submit]',[submit]);
  const backdrop=e(), dialog=e(), close=e(), work=e(), stay=e();
  dialog.matches.set('a[href],button:not([disabled])',[close,work,stay]);
  backdrop.matches.set('.inquiry-modal',[dialog]);
  backdrop.matches.set('[data-inquiry-close]',[close,stay]);
  backdrop.matches.set('a[href],button:not([disabled])',[close,work,stay]);
  root.matches.set('[data-estimate]',[estimate]);
  root.matches.set('[data-currency]',currency);
  root.matches.set('[data-type]',types);
  root.matches.set('[data-pages]',pages);
  root.matches.set('[data-addon]',addons);
  for(const addon of addons)root.matches.set('[data-addon-key="'+addon.dataset.addonKey+'"]',[addon]);
  document.body=e();
  document.activeElement=document.body;
  document.title='Nusiq';
  const selectors=new Map([
    ['.menu-toggle',[menu]],['.site-nav',[nav]],['[data-estimator]',estimator?[root]:[]],
    ['select[name="project_type"]',form?[typeSelect]:[]],
    ['select[name="currency"]',form?[currencySelect]:[]],
    ['[data-estimate-field]',form?[estimateField]:[]],
    ['[data-page-range-field]',form?[pageRangeField]:[]],
    ['[data-addons-field]',form?[addonsField]:[]],
    ['[data-project-form]',form?[projectForm]:[]],
    ['[data-inquiry-modal]',modal?[backdrop]:[]]
  ]);
  document.querySelectorAll=q=>selectors.get(q)||[];
  document.querySelector=q=>document.querySelectorAll(q)[0]||null;
  window.location={href:'https://example.test/start-a-project/'+(modal?'?inquiry=success':'')};
  window.history={replaceState(_state,_title,url){window.location.href=url;}};
  window.requestAnimationFrame=fn=>fn();
  window.setTimeout=fn=>fn();
  window.atelierData={rates};
  const localStorage={getItem(k){if(blockedStorage)throw Error('storage disabled');return storage.get(k)||null;},setItem(k,v){if(blockedStorage)throw Error('storage disabled');storage.set(k,String(v));}};
  vm.runInNewContext(code,{document,window,localStorage,URL,console});
  return {document,window,root,menu,nav,estimate,currency,types,pages,addons,typeSelect,currencySelect,estimateField,pageRangeField,addonsField,projectForm,submit,backdrop,dialog,close,work,stay,storage};
}
const active=els=>els.filter(e=>e.classList.contains('active'));
const selectType=(p,value)=>{p.typeSelect.value=value;p.typeSelect.dispatch('change');};

test('Fresh visitor defaults to USD and correct business starting estimate',()=>{
  const p=page({form:false});
  assert.equal(active(p.currency)[0].dataset.currency,'USD');
  assert.equal(p.estimate.textContent,'$400 – $500');
  assert.equal(p.currency[0].getAttribute('aria-pressed'),'true');
  assert.equal(p.currency[1].getAttribute('aria-pressed'),'false');
});
test('GBP, EUR, ZAR and USD calculate the expected starting ranges',()=>{
  const p=page();
  for(const [i,expected] of [[1,'£300 – £375'],[2,'€350 – €450'],[3,'R6,700 – R8,400'],[0,'$400 – $500']]){
    p.currency[i].click();
    assert.equal(p.estimate.textContent,expected);
    assert.equal(p.estimateField.value,expected);
    assert.equal(p.currencySelect.value,p.currency[i].dataset.currency);
  }
});
test('Homepage selections carry to project form, including currency, pages and add-ons',()=>{
  const p=page({form:false});
  p.types[1].click();
  p.pages[2].click();
  p.addons[0].click();
  p.addons[1].click();
  p.currency[2].click();
  const q=page({storage:p.storage});
  assert.equal(q.typeSelect.value,'E-commerce');
  assert.equal(q.currencySelect.value,'EUR');
  assert.equal(q.estimate.textContent,'€1,375 – €1,725');
  assert.equal(q.estimate.textContent,p.estimate.textContent);
  assert.equal(q.estimateField.value,p.estimate.textContent);
  assert.equal(q.pageRangeField.value,'7+ pages');
  assert.equal(q.addonsField.value,'Copywriting, SEO & Analytics');
});
test('Rand persists to the project form with correctly rounded scope totals',()=>{
  const p=page({form:false});
  p.types[1].click();
  p.pages[2].click();
  p.addons[0].click();
  p.addons[1].click();
  p.currency[3].click();
  const q=page({storage:p.storage});
  assert.equal(q.currencySelect.value,'ZAR');
  assert.equal(q.estimate.textContent,'R26,100 – R32,600');
  assert.equal(q.estimateField.value,p.estimate.textContent);
});
test('Retired KES browser preferences recover to USD',()=>{
  const p=page({storage:new Map([['atelierCurrency','KES']])});
  assert.equal(p.currencySelect.value,'USD');
  assert.equal(p.storage.get('atelierCurrency'),'USD');
  assert.equal(p.estimate.textContent,'$400 – $500');
});
test('Missing or invalid configured Rand rates use the verified snapshot fallback',()=>{
  const p=page({rates:{ZAR:0}});
  p.currency[3].click();
  assert.equal(p.estimate.textContent,'R6,700 – R8,400');
});
test('Manual-scope types do not display stale estimates or page counts',()=>{
  const p=page();
  p.types[0].click();
  p.pages[2].click();
  for(const val of ['Mobile App Development','SEO or Marketing','Not sure yet']){
    selectType(p,val);
    assert.equal(p.typeSelect.value,val);
    assert.equal(p.estimateField.value,'Scope review required');
    assert.equal(p.pageRangeField.value,'Not applicable');
    assert(p.pages.every(e=>e.disabled));
    p.currency[2].click();
    assert.equal(p.estimate.textContent,'Scope review required');
  }
  const q=page({storage:p.storage});
  assert.equal(q.typeSelect.value,'Not sure yet');
  q.types[0].click();
  assert(q.pages.every(e=>!e.disabled));
  assert.equal(q.pageRangeField.value,'7+ pages');
});
test('Storage unavailable does not prevent estimator or mobile menu working',()=>{
  const p=page({blockedStorage:true});
  p.currency[1].click();
  assert.equal(p.estimate.textContent,'£300 – £375');
  p.menu.click();
  assert.equal(p.menu.getAttribute('aria-expanded'),'true');
  assert(p.nav.classList.contains('open'));
  p.menu.click();
  assert.equal(p.menu.getAttribute('aria-expanded'),'false');
});
test('Invalid form leaves button enabled; valid submit disables; pageshow restores',()=>{
  const p=page();
  p.projectForm.invalid=true;
  p.projectForm.dispatch('submit');
  assert(!p.submit.disabled);
  p.projectForm.invalid=false;
  p.projectForm.dispatch('submit');
  assert(p.submit.disabled);
  assert.equal(p.submit.getAttribute('aria-busy'),'true');
  p.window.dispatch('pageshow');
  assert(!p.submit.disabled);
  assert.equal(p.submit.textContent,'Send my project brief');
});
test('Modal initial focus, forward/reverse trap, Escape and restoration',()=>{
  const p=page({modal:true});
  assert.equal(p.document.activeElement,p.dialog);
  assert(p.document.body.classList.contains('inquiry-modal-open'));
  let ev=p.document.dispatch('keydown',{key:'Tab',shiftKey:true});
  assert(ev.defaultPrevented);
  assert.equal(p.document.activeElement,p.stay);
  ev=p.document.dispatch('keydown',{key:'Tab',shiftKey:false});
  assert(ev.defaultPrevented);
  assert.equal(p.document.activeElement,p.close);
  ev=p.document.dispatch('keydown',{key:'Escape'});
  assert(ev.defaultPrevented);
  assert(p.backdrop.removed);
  assert(!p.document.body.classList.contains('inquiry-modal-open'));
  assert.equal(p.document.activeElement,p.submit);
  assert(!new URL(p.window.location.href).searchParams.has('inquiry'));
  assert.equal(p.document.handlers.get('keydown').size,1);
  assert(!p.document.dispatch('keydown',{key:'Tab',shiftKey:false}).defaultPrevented);
});
test('Stay on this page and outside click close the modal',()=>{
  const p=page({modal:true});
  assert(p.stay.dispatch('click').defaultPrevented);
  assert(p.backdrop.removed);
  const q=page({modal:true});
  q.backdrop.dispatch('click',{target:q.backdrop});
  assert(q.backdrop.removed);
});
test('General contact form works without an estimator and restores button',()=>{
  const p=page({estimator:false,contact:true});
  p.projectForm.dispatch('submit');
  assert(p.submit.disabled);
  assert.equal(p.submit.textContent,'Sending your message…');
  p.window.dispatch('pageshow');
  assert(!p.submit.disabled);
  assert.equal(p.submit.textContent,'Send my message');
});
test('Mobile menu closes with Escape and restores focus',()=>{
  const p=page();
  p.menu.click();
  p.document.dispatch('keydown',{key:'Escape'});
  assert.equal(p.menu.getAttribute('aria-expanded'),'false');
  assert.equal(p.document.activeElement,p.menu);
});
console.log(passed+' automated JavaScript regression checks passed.');

