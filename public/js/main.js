const P={f:[["4 Year Super Specialization Program","Class 10th or equivalent"],["3 Year Specialization Program","Class 10th or equivalent"],["2 Year Advanced Program","Class 10th or equivalent"],["1 Year Foundation Program","Class 10th or equivalent"],["2 Year Post Graduate Program","Class 10th or equivalent"],["4 Years – B. Des","Class 10th or equivalent"],["3 Years – B. Voc","Class 10th or equivalent"],["2 Years – M. Voc","Class 10th or equivalent"]]};
P.i=P.f.map(([a,b])=>[a,b.replace("Fashion","Interior")]);
const tb=document.getElementById("tb"),tbCert=document.getElementById("tbCert"),tbDeg=document.getElementById("tbDeg");
const pArea=document.querySelector(".programme-table-area");
let dbCourses=null;
if(pArea&&pArea.dataset.courses){try{const parsed=JSON.parse(pArea.dataset.courses);if(parsed&&parsed.f&&(parsed.f.cert.length||parsed.f.deg.length||parsed.i.cert.length||parsed.i.deg.length)){dbCourses=parsed;}}catch(e){}}
if(tb||tbCert||tbDeg){
const rows=arr=>arr.map(r=>`<tr><td>${r[0]}</td><td>${r[1]}</td></tr>`).join("");
const show=k=>{
if(dbCourses&&dbCourses[k]){
const cert=dbCourses[k].cert||[],deg=dbCourses[k].deg||[];
if(tb)tb.innerHTML=rows(cert.concat(deg));
if(tbCert)tbCert.innerHTML=rows(cert);
if(tbDeg)tbDeg.innerHTML=rows(deg);
return;
}
if(tb)tb.innerHTML=rows(P[k]);
if(tbCert)tbCert.innerHTML=rows(P[k].slice(0,5));
if(tbDeg)tbDeg.innerHTML=rows(P[k].slice(5));
};
show("f");
document.querySelectorAll(".tab").forEach(t=>t.onclick=()=>{document.querySelectorAll(".tab").forEach(x=>x.classList.remove("on"));t.classList.add("on");document.querySelectorAll(".tab").forEach(x=>x.setAttribute("aria-selected",String(x===t)));show(t.dataset.t)});
}
const M=[["Ananya Panday","Actor & Style Influencer","images/mentors/ananya-panday.jpg?v=2"],["Gauri Khan","Interior Designer & Creative Entrepreneur","images/mentors/gauri-khan.jpg"],["Manish Malhotra","Fashion Designer & Couturier","images/mentors/manish-malhotra.jpg"],["Twinkle Khanna","Author, Designer & Creative Entrepreneur","images/mentors/twinkle-khanna.jpg"],["Ashley Rebello","Renowned Costume Designer","images/mentors/ashley-rebello.jpg"],["Bharat Dorris","Celebrity Hair & Makeup Artists","images/mentors/bharat-dorris.jpg"]];
let H=M.map(m=>[m[0],m[1],m[2]]);H[1][1]="Celebrity Interior Designer";let hi=0;
const hd=document.getElementById("hDots");const py=document.getElementById("pyr");
if(py&&py.dataset.slides){try{const parsed=JSON.parse(py.dataset.slides);if(Array.isArray(parsed)&&parsed.length){H=parsed;}}catch(e){}}
if(hd&&py&&H.length){
hd.innerHTML=H.map((_,i)=>`<button aria-label="Slide ${i+1}"></button>`).join("");
py.innerHTML=H.map(h=>`<div class="pc"><img alt="${h[0]}" src="${h[2]}"><div class="cap"><b>${h[0]}</b><small>${h[1]}</small></div></div>`).join("");
const hs=i=>{hi=i;const n=H.length;[...py.children].forEach((c,j)=>{const o=(j-i+n)%n;c.className="pc "+(o==0?"p0":o==1?"pr":o==n-1?"pl":"pb")});[...hd.children].forEach((d,j)=>d.classList.toggle("on",j==i))};
[...py.children].forEach((c,j)=>c.onclick=()=>hs(j));
[...hd.children].forEach((d,i)=>d.onclick=()=>hs(i));hs(H.length>1?1:0);setInterval(()=>hs((hi+1)%H.length),4000);
}

(function(){var s=document.getElementById('gallery');if(!s)return;var t=s.querySelector('.gal-track'),d=s.querySelector('.gal-dots'),e=s.querySelector('.gal-empty'),i=0,timer;
function vis(){return[].filter.call(t.children,function(x){return x.style.display!='none'})}
function per(){return innerWidth<=760?1:innerWidth<=1024?2:3}
function pages(){return Math.max(1,vis().length-per()+1)}
function draw(){if(!t.children.length){if(e)e.style.display='block';if(d)d.innerHTML='';return}var n=pages();if(i>=n)i=0;if(i<0)i=n-1;d.innerHTML='';for(var k=0;k<Math.min(n,4);k++){var b=document.createElement('button');b.setAttribute('aria-label','Slide '+(k+1));if(k==i%4)b.className='on';(function(k){b.onclick=function(){i=k;draw()}})(k);d.appendChild(b)}var f=t.children[0];t.style.transform='translateX(-'+(i*(f.offsetWidth+10))+'px)'}
s.querySelector('.l').onclick=function(){i--;draw()};s.querySelector('.r').onclick=function(){i++;draw()};
s.querySelectorAll('.gal-filters button').forEach(function(b){b.onclick=function(){s.querySelectorAll('.gal-filters button').forEach(function(x){x.classList.remove('on')});b.classList.add('on');var f=b.dataset.f,c=0;[].forEach.call(t.children,function(x){var ok=f=='all'||x.dataset.cat.split(' ').indexOf(f)>-1;x.style.display=ok?'':'none';if(ok)c++});e.style.display=c?'none':'block';i=0;draw()}});
addEventListener('resize',draw);draw();setInterval(function(){i++;draw()},4000)})();

document.querySelectorAll('.fq,.wu-fq').forEach(function(d){d.addEventListener('toggle',function(){if(d.open)document.querySelectorAll('.fq,.wu-fq').forEach(function(o){if(o!==d)o.open=false})})});

(function(){
    var btn=document.getElementById('navToggle'),menu=document.getElementById('mobileNav');
    if(!btn||!menu)return;
    function closeMenu(){
        menu.setAttribute('hidden','');
        btn.classList.remove('on');
        btn.setAttribute('aria-expanded','false');
        menu.querySelectorAll('.mobile-has-sub.is-open').forEach(function(li){
            li.classList.remove('is-open');
            var tb=li.querySelector('.mobile-sub-toggle');
            if(tb)tb.setAttribute('aria-expanded','false');
        });
    }
    btn.addEventListener('click',function(e){
        e.stopPropagation();
        var open=menu.hasAttribute('hidden');
        if(open){menu.removeAttribute('hidden');btn.classList.add('on');btn.setAttribute('aria-expanded','true');}
        else{closeMenu();}
    });
    menu.querySelectorAll('.mobile-sub-toggle').forEach(function(t){
        t.addEventListener('click',function(e){
            e.preventDefault();
            e.stopPropagation();
            var li=t.closest('.mobile-has-sub');
            if(!li)return;
            var isOpen=li.classList.contains('is-open');
            menu.querySelectorAll('.mobile-has-sub.is-open').forEach(function(other){
                if(other!==li){
                    other.classList.remove('is-open');
                    var ob=other.querySelector('.mobile-sub-toggle');
                    if(ob)ob.setAttribute('aria-expanded','false');
                }
            });
            li.classList.toggle('is-open',!isOpen);
            t.setAttribute('aria-expanded',String(!isOpen));
        });
    });
    menu.querySelectorAll('a').forEach(function(a){
        a.addEventListener('click',closeMenu);
    });
    document.addEventListener('click',function(e){
        if(!menu.hasAttribute('hidden')&&!menu.contains(e.target)&&!btn.contains(e.target)){
            closeMenu();
        }
    });
    document.addEventListener('keydown',function(e){
        if(e.key==='Escape'&&!menu.hasAttribute('hidden')){
            closeMenu();
            btn.focus();
        }
    });
})();

(function(){
    var items=document.querySelectorAll('.about-copy,.about-media,.programme-intro,.programme-card,.programme-details,.why-copy,.reason-card,.fbar,.partner-pill,.mentor-intro,.mentor-portrait,.gal-item,.bl-card,.fq,.cr-copy,.cr-form,.inner-card,.mentor-detail-card,.cta-strip');
    if(!items.length)return;
    if(!('IntersectionObserver' in window)||window.matchMedia('(prefers-reduced-motion: reduce)').matches){
        items.forEach(function(el){el.classList.add('in');});
        return;
    }
    var groups={};
    items.forEach(function(el){
        el.classList.add('reveal');
        var p=el.parentElement;
        var key=p?Array.prototype.indexOf.call(p.children,el):0;
        if(el.matches('.programme-card,.reason-card,.partner-pill,.mentor-portrait,.bl-card,.inner-card,.mentor-detail-card,.fq')){
            el.style.transitionDelay=(Math.min(key,5)*90)+'ms';
        }
    });
    var io=new IntersectionObserver(function(entries){
        entries.forEach(function(entry){
            if(entry.isIntersecting){
                entry.target.classList.add('in');
                io.unobserve(entry.target);
            }
        });
    },{threshold:0.12,rootMargin:'0px 0px -30px 0px'});
    items.forEach(function(el){io.observe(el);});
})();

(function(){
    var loader=document.getElementById('pageLoader');
    if(!loader)return;
    var hide=function(){loader.classList.add('done');};
    if(document.readyState==='complete'){setTimeout(hide,900);}
    else{window.addEventListener('load',function(){setTimeout(hide,900);});}
    setTimeout(hide,2200);
})();

(function(){
    var wrap=document.getElementById('wcWrap'),stage=document.getElementById('wcStage');
    if(!wrap||!stage)return;
    function fit(){
        if(window.innerWidth<=760){stage.style.transform='none';return;}
        stage.style.transform='scale('+(wrap.clientWidth/1600)+')';
    }
    fit();
    window.addEventListener('resize',fit);
})();

(function(){
    var wrap=document.getElementById('abWrap'),stage=document.getElementById('abStage');
    if(!wrap||!stage)return;
    function fit(){
        if(window.innerWidth<=760){stage.style.transform='none';return;}
        stage.style.transform='scale('+(wrap.clientWidth/1600)+')';
    }
    fit();
    window.addEventListener('resize',fit);
})();

(function(){
    var qEl=document.getElementById('abpQuoteText'),aEl=document.getElementById('abpQuoteAuthor'),imgEl=document.getElementById('abpQuoteImg'),dots=document.getElementById('abpTestiDots');
    if(!qEl||!aEl||!dots)return;
    var base=(imgEl&&imgEl.dataset.base)?imgEl.dataset.base.replace(/\/$/,''):'/images/testimonials';
    var items=[
        {q:'\u201cAttending NIF\u2019s fashion designing classes was transformative. The curriculum blended theory with practical skills, and the supportive instructors shaped my passion for design. Participating in New York Fashion Week as a dress designer was exhilarating.\u201d',a:'VANSHIKA BHANUSHALI \u2014 Fashion Design',img:'vanshika.webp'},
        {q:'\u201cIt\u2019s an awesome experience studying here considering faculties, classrooms and the overall ambiance. Participating in Kala Ghoda Arts Festival 2024 with our mentors gave us a chance to learn and showcase our work.\u201d',a:'ZOYA KHAN \u2014 Interior Design',img:'zoya.webp'},
        {q:'\u201cThe classrooms and the faculty are really nice. Recently I got a chance to participate in New York Fashion Week where I learnt a lot about teamwork, fashion and many more things.\u201d',a:'KHUSHI PAREKH \u2014 Fashion Design',img:'khushi.webp'},
        {q:'\u201cAll the faculties here are incredibly helpful. Participating in the Kala Ghoda Arts Festival was a great learning process, and our mentors guided us the whole time.\u201d',a:'MAHEK JADHAV \u2014 Interior Design',img:'mahek.webp'},
        {q:'\u201cFor studying fashion designing, NIF Ghatkopar is an excellent place. As a first-year student I\u2019m really liking the atmosphere and the faculties, and the experience so far is amazing.\u201d',a:'SANIKA RANE \u2014 Fashion Design',img:'sanika.webp'},
        {q:'\u201cThe teachers are fantastic and there is a good balance of theory and practical application. Hands-on projects, workshops and participating in the Kala Ghoda Art Festival greatly enhanced my skills.\u201d',a:'BHAVIKA GEHANI \u2014 Interior Design',img:'bhavika.webp'},
        {q:'\u201cAt NIF Ghatkopar, I\u2019ve had incredible opportunities for growth. My experience with the Lakme Fashion Week implementation team was transformative, giving me firsthand insights into backstage operations.\u201d',a:'SAKSHI BADALA \u2014 Fashion Design',img:'sakshi.webp'}
    ];
    var btns=dots.querySelectorAll('button'),cur=0,timer=null;
    function show(idx){
        cur=(idx+items.length)%items.length;
        qEl.textContent=items[cur].q;
        aEl.textContent=items[cur].a;
        if(imgEl&&items[cur].img){
            imgEl.src=base+'/'+items[cur].img;
            imgEl.alt=items[cur].a+' \u2014 NIF Global Ghatkopar';
        }
        btns.forEach(function(b,i){b.classList.toggle('on',i===cur);});
    }
    function start(){
        clearInterval(timer);
        timer=setInterval(function(){show(cur+1);},4500);
    }
    btns.forEach(function(btn){
        btn.addEventListener('click',function(){
            show(Number(btn.dataset.idx)||0);
            start();
        });
    });
    var wrap=dots.closest('.abp-testi-wrap');
    if(wrap){
        wrap.addEventListener('mouseenter',function(){clearInterval(timer);});
        wrap.addEventListener('mouseleave',start);
    }
    start();
})();

(function(){
    var tabs=document.getElementById('glTabs'),grid=document.getElementById('glGrid');
    if(!tabs||!grid)return;
    var btns=tabs.querySelectorAll('button'),cards=grid.querySelectorAll('.gl-card');
    btns.forEach(function(btn){
        btn.addEventListener('click',function(){
            btns.forEach(function(b){
                var active=b===btn;
                b.classList.toggle('on',active);
                b.setAttribute('aria-selected',active?'true':'false');
            });
            var f=btn.dataset.f;
            cards.forEach(function(card){
                var cats=(card.dataset.cat||'').split(' ');
                var show=f==='all'||cats.indexOf(f)>-1;
                card.classList.toggle('is-hidden',!show);
            });
        });
    });
})();

(function(){
    var tabs=document.getElementById('blpTabs'),grid=document.getElementById('blpGrid');
    if(!tabs||!grid)return;
    var btns=tabs.querySelectorAll('button'),cards=grid.querySelectorAll('.blp-card');
    btns.forEach(function(btn){
        btn.addEventListener('click',function(){
            btns.forEach(function(b){
                var active=b===btn;
                b.classList.toggle('on',active);
                b.setAttribute('aria-selected',active?'true':'false');
            });
            var f=btn.dataset.f;
            cards.forEach(function(card){
                var cats=(card.dataset.cat||'').split(' ');
                var show=f==='all'||cats.indexOf(f)>-1;
                card.classList.toggle('is-hidden',!show);
            });
        });
    });
})();

(function(){
    var popup=document.getElementById('admissionPopup');
    if(!popup)return;
    var key='nif_admission_popup_shown';
    try{
        if(sessionStorage.getItem(key)==='1')return;
    }catch(e){}
    function openPopup(){
        popup.classList.add('is-open');
        popup.setAttribute('aria-hidden','false');
        document.body.classList.add('popup-open');
        try{sessionStorage.setItem(key,'1');}catch(e){}
    }
    function closePopup(){
        popup.classList.remove('is-open');
        popup.setAttribute('aria-hidden','true');
        document.body.classList.remove('popup-open');
    }
    popup.querySelectorAll('[data-popup-close]').forEach(function(el){
        el.addEventListener('click',closePopup);
    });
    document.addEventListener('keydown',function(e){
        if(e.key==='Escape'&&popup.classList.contains('is-open')){
            closePopup();
        }
    });
    var delay=1050;
    if(document.readyState==='complete'){setTimeout(openPopup,delay);}
    else{window.addEventListener('load',function(){setTimeout(openPopup,delay);});}
})();

(function(){
    var mq=window.matchMedia('(max-width: 760px)');

    function initMobileSlider(trackSelector,cardSelector,intervalMs){
        var track=document.querySelector(trackSelector);
        if(!track)return;
        var cards=track.querySelectorAll(cardSelector);
        if(cards.length<2)return;
        var timer=null,resumeTimer=null,idx=0;

        function goTo(i){
            idx=(i+cards.length)%cards.length;
            var left=cards[idx].offsetLeft-track.offsetLeft;
            track.scrollTo({left:left,behavior:'smooth'});
        }

        function start(){
            clearInterval(timer);
            if(!mq.matches)return;
            timer=setInterval(function(){goTo(idx+1);},intervalMs||3200);
        }

        function pause(){
            clearInterval(timer);
            clearTimeout(resumeTimer);
        }

        function scheduleResume(){
            clearTimeout(resumeTimer);
            resumeTimer=setTimeout(start,4000);
        }

        track.addEventListener('touchstart',pause,{passive:true});
        track.addEventListener('touchend',scheduleResume,{passive:true});
        track.addEventListener('pointerdown',pause,{passive:true});
        track.addEventListener('pointerup',scheduleResume,{passive:true});
        track.addEventListener('scroll',function(){
            if(!mq.matches)return;
            var sl=track.scrollLeft+track.offsetLeft;
            var best=0,bestDist=Infinity;
            for(var j=0;j<cards.length;j++){
                var d=Math.abs(cards[j].offsetLeft-sl);
                if(d<bestDist){bestDist=d;best=j;}
            }
            idx=best;
        },{passive:true});

        if(mq.addEventListener)mq.addEventListener('change',start);
        else if(mq.addListener)mq.addListener(start);
        start();
    }

    initMobileSlider('.wc-cards','.wc-card',3200);
    initMobileSlider('.programme-cards','.programme-card',3400);
})();

(function(){
    var bar=document.getElementById('stickyCtaBar');
    if(!bar)return;
    var ticking=false;
    function update(){
        ticking=false;
        var doc=document.documentElement;
        var atBottom=(window.scrollY+window.innerHeight)>=(doc.scrollHeight-120);
        bar.classList.toggle('is-hidden',atBottom);
    }
    function onScroll(){
        if(!ticking){
            ticking=true;
            window.requestAnimationFrame(update);
        }
    }
    window.addEventListener('scroll',onScroll,{passive:true});
    window.addEventListener('resize',onScroll,{passive:true});
    update();
})();
