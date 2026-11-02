/* Front-end teaching demo: localStorage is not a production database or secure admin backend. */
(() => {
  const STORAGE_KEY = 'foxCitiesRunFestRegistrationsV1';
  const prices = {Marathon:110,'Half Marathon':85,'5K':35};
  const getRunners = () => { try { const data = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]'); return Array.isArray(data) ? data : []; } catch { return []; } };
  const saveRunners = data => localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
  const registerForm = document.getElementById('registerForm');
  if (registerForm) {
    registerForm.addEventListener('submit', e => {
      e.preventDefault();
      if (!registerForm.reportValidity()) return;
      const data = new FormData(registerForm);
      const firstName = String(data.get('firstName')).trim();
      const lastName = String(data.get('lastName')).trim();
      const email = String(data.get('email')).trim();
      const race = String(data.get('race'));
      const message = document.getElementById('registerMessage');
      if (!firstName || !lastName || !email || !Object.hasOwn(prices,race)) {message.textContent = 'Please complete all fields.';return;}
      try {
        const runners = getRunners();
        runners.unshift({id: (crypto.randomUUID ? crypto.randomUUID() : String(Date.now())+Math.random()), firstName,lastName,email,race,registeredAt:new Date().toISOString()});
        saveRunners(runners);
        registerForm.reset();
        message.textContent = 'Success! Your demo registration was saved. Check the admin dashboard.';
        message.style.color = '#d7fa54';
      } catch { message.textContent = 'Unable to save. Check browser storage settings.'; message.style.color = '#ffb7b7'; }
    });
  }
  const rows = document.getElementById('runnerRows');
  if (!rows) return;
  const search = document.getElementById('searchRunners');
  const filter = document.getElementById('filterRace');
  const adminMessage = document.getElementById('adminMessage');
  const setText = (id,value) => document.getElementById(id).textContent = value;
  const render = () => {
    const all = getRunners();
    const counts = {Marathon:0,'Half Marathon':0,'5K':0};
    all.forEach(r => {if (Object.hasOwn(counts,r.race)) counts[r.race]++;});
    setText('totalRunners',all.length); setText('marathonCount',counts.Marathon); setText('halfCount',counts['Half Marathon']); setText('fiveKCount',counts['5K']);
    [['Marathon','marathon'],['Half Marathon','half'],['5K','fiveK']].forEach(([race,prefix]) => {
      const pct = all.length ? Math.round(counts[race]/all.length*100) : 0;
      setText(prefix+'Pct',pct+'%');document.getElementById(prefix+'Bar').style.width = pct+'%';
    });
    const q = search.value.toLowerCase().trim();
    const matching = all.filter(r => (!filter.value || r.race === filter.value) && (`${r.firstName} ${r.lastName} ${r.email}`).toLowerCase().includes(q));
    rows.replaceChildren();
    if (!matching.length) {
      const tr = document.createElement('tr'); const td = document.createElement('td'); td.colSpan=4;td.className='empty-cell';td.textContent=all.length?'No matching registrations.':'No registrations yet. Use the public homepage form to add a runner.';tr.append(td);rows.append(tr);
    }
    matching.forEach(r => {
      const tr=document.createElement('tr');
      const person=document.createElement('td');const name=document.createElement('div');name.className='runner-name';name.textContent=`${r.firstName} ${r.lastName}`;const email=document.createElement('div');email.className='runner-email';email.textContent=r.email;person.append(name,email);
      const race=document.createElement('td');const chip=document.createElement('span');chip.className='race-chip';chip.textContent=r.race;race.append(chip);
      const date=document.createElement('td');const d=new Date(r.registeredAt);date.textContent=Number.isNaN(d.getTime())?'—':d.toLocaleDateString();
      const action=document.createElement('td');const del=document.createElement('button');del.type='button';del.className='delete-btn';del.textContent='Remove';del.setAttribute('aria-label',`Remove ${r.firstName} ${r.lastName}`);del.addEventListener('click',()=>{if(confirm(`Remove ${r.firstName} ${r.lastName} from this demo?`)){saveRunners(getRunners().filter(x=>x.id!==r.id));render();}});action.append(del);
      tr.append(person,race,date,action);rows.append(tr);
    });
    adminMessage.textContent=`Showing ${matching.length} of ${all.length} registrations`;
  };
  search.addEventListener('input',render);filter.addEventListener('change',render);
  document.getElementById('exportCsv').addEventListener('click',()=>{
    const all=getRunners();if(!all.length){adminMessage.textContent='No registrations to export.';return;}
    const quote=value=>'"'+String(value??'').replace(/^[=+@\-\t\r]/,'\'$&').replace(/"/g,'""')+'"';
    const lines=[['First name','Last name','Email','Race','Registered at'],...all.map(r=>[r.firstName,r.lastName,r.email,r.race,r.registeredAt])];
    const csv=lines.map(row=>row.map(quote).join(',')).join('\r\n');
    const blob=new Blob([csv],{type:'text/csv;charset=utf-8;'});const url=URL.createObjectURL(blob);const a=document.createElement('a');a.href=url;a.download='marathon-registrations.csv';document.body.append(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(url),1000);
  });
  render();
})();
