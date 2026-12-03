(function(){
  var root=document.documentElement;
  var reducedMotion=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer=window.matchMedia&&window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  function revealOnScroll(){
    var items=document.querySelectorAll('[data-reveal]');
    if(!items.length){root.classList.add('js');return;}

    document.querySelectorAll('.grid,.creative-grid,.skills').forEach(function(group){
      Array.prototype.forEach.call(group.children,function(item,index){
        if(item.hasAttribute('data-reveal'))item.style.setProperty('--reveal-delay',Math.min(index*70,280)+'ms');
      });
    });
    document.querySelectorAll('.skills .chips').forEach(function(group){
      Array.prototype.forEach.call(group.children,function(item,index){
        item.style.setProperty('--reveal-delay',Math.min(index*42,250)+'ms');
      });
    });

    if(reducedMotion||!('IntersectionObserver' in window)){
      items.forEach(function(item){item.classList.add('is-visible');});
      root.classList.add('js');
      return;
    }

    var observer=new IntersectionObserver(function(entries){
      entries.forEach(function(entry){
        if(entry.isIntersecting){
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    },{threshold:.08,rootMargin:'0px 0px -48px 0px'});
    items.forEach(function(item){observer.observe(item);});
    root.classList.add('js');
  }

  function initNetworkAnimation(){
    var canvas=document.getElementById('net');
    var hero=document.getElementById('top');
    var ctx=canvas&&canvas.getContext?canvas.getContext('2d'):null;
    if(!canvas||!hero||!ctx)return;

    var nodes=[],width=0,height=0,frame=0,visible=!('IntersectionObserver' in window);
    var mouse={x:0,y:0,active:false};
    var nodeCount=0;

    function sizeCanvas(){
      var dpr=Math.min(window.devicePixelRatio||1,2);
      width=canvas.clientWidth;
      height=canvas.clientHeight;
      canvas.width=width*dpr;
      canvas.height=height*dpr;
      ctx.setTransform(dpr,0,0,dpr,0,0);
    }
    function resetNodes(){
      sizeCanvas();
      nodes=[];
      nodeCount=width<600?28:48;
      for(var i=0;i<nodeCount;i++){
        nodes.push({
          x:Math.random()*width,
          y:Math.random()*height,
          vx:(Math.random()-.5)*.25,
          vy:(Math.random()-.5)*.25,
          radius:3+Math.random()*5
        });
      }
    }
    function draw(){
      frame=0;
      if(document.hidden||(!visible&&!reducedMotion))return;
      ctx.clearRect(0,0,width,height);
      var lineRange=Math.min(width,height)*.28;

      for(var i=0;i<nodes.length;i++){
        var a=nodes[i];
        if(!reducedMotion){
          a.x+=a.vx;
          a.y+=a.vy;
          if(a.x<0||a.x>width)a.vx*=-1;
          if(a.y<0||a.y>height)a.vy*=-1;
          if(mouse.active){
            var dx=a.x-mouse.x,dy=a.y-mouse.y,distance=Math.hypot(dx,dy);
            if(distance>0&&distance<95){
              var push=(1-distance/95)*.75;
              a.x+=dx/distance*push;
              a.y+=dy/distance*push;
            }
          }
        }
        for(var j=i+1;j<nodes.length;j++){
          var b=nodes[j],gap=Math.hypot(a.x-b.x,a.y-b.y);
          if(gap<lineRange){
            ctx.strokeStyle='rgba(120,210,170,'+(.28*(1-gap/lineRange))+')';
            ctx.lineWidth=1.5;
            ctx.beginPath();
            ctx.moveTo(a.x,a.y);
            ctx.lineTo(b.x,b.y);
            ctx.stroke();
          }
        }
      }
      if(mouse.active&&!reducedMotion){
        for(var k=0;k<nodes.length;k++){
          var near=nodes[k],cursorGap=Math.hypot(near.x-mouse.x,near.y-mouse.y);
          if(cursorGap<145){
            ctx.strokeStyle='rgba(77,223,156,'+(.16*(1-cursorGap/145))+')';
            ctx.lineWidth=1;
            ctx.beginPath();
            ctx.moveTo(near.x,near.y);
            ctx.lineTo(mouse.x,mouse.y);
            ctx.stroke();
          }
        }
      }
      for(var n=0;n<nodes.length;n++){
        var point=nodes[n];
        ctx.fillStyle='rgba(130,205,175,.45)';
        ctx.beginPath();
        ctx.arc(point.x,point.y,point.radius,0,Math.PI*2);
        ctx.fill();
      }
      if(!reducedMotion&&visible&&!document.hidden)frame=requestAnimationFrame(draw);
    }
    function start(){
      if(reducedMotion){
        if(!document.hidden)draw();
        return;
      }
      if(visible&&!document.hidden&&!frame)frame=requestAnimationFrame(draw);
    }
    function stop(){
      if(frame){cancelAnimationFrame(frame);frame=0;}
    }

    resetNodes();
    if(reducedMotion){visible=true;draw();}
    else start();
    window.addEventListener('resize',function(){
      resetNodes();
      if(reducedMotion)draw();
      else if(visible){stop();start();}
    });
    document.addEventListener('visibilitychange',function(){
      if(document.hidden)stop();
      else start();
    });
    if(finePointer&&!reducedMotion){
      hero.addEventListener('pointermove',function(event){
        var rect=canvas.getBoundingClientRect();
        mouse.x=event.clientX-rect.left;
        mouse.y=event.clientY-rect.top;
        mouse.active=true;
      });
      hero.addEventListener('pointerleave',function(){mouse.active=false;});
    }
    if('IntersectionObserver' in window){
      var observer=new IntersectionObserver(function(entries){
        visible=entries.some(function(entry){return entry.isIntersecting;});
        if(visible)start();
        else stop();
      },{threshold:0});
      observer.observe(hero);
    }
  }

  function initCreativeFilters(){
    var filters=document.querySelectorAll('.filter-tabs [data-filter]');
    var cards=document.querySelectorAll('.creative-card');
    if(!filters.length||!cards.length)return;

    filters.forEach(function(button){
      button.addEventListener('click',function(){
        var selected=button.getAttribute('data-filter');
        filters.forEach(function(tab){
          var active=tab===button;
          tab.classList.toggle('on',active);
          tab.setAttribute('aria-pressed',active?'true':'false');
        });
        cards.forEach(function(card){
          if(card._filterTimer){clearTimeout(card._filterTimer);card._filterTimer=0;}
          card.classList.remove('filter-in','filter-out');
          var show=selected==='all'||card.getAttribute('data-category')===selected;
          if(show&&card.hidden){
            card.hidden=false;
            if(!reducedMotion){
              card.classList.add('filter-in');
              requestAnimationFrame(function(){card.classList.remove('filter-in');});
            }
          }else if(!show&&!card.hidden){
            if(reducedMotion){card.hidden=true;return;}
            card.classList.add('filter-out');
            card._filterTimer=setTimeout(function(){
              card.hidden=true;
              card.classList.remove('filter-out');
              card._filterTimer=0;
            },200);
          }
        });
      });
    });
  }

  function initLightbox(){
    var lightbox=document.getElementById('lightbox');
    var image=document.getElementById('lightbox-image');
    var media=document.getElementById('lightbox-media');
    var status=document.getElementById('lightbox-status');
    var closeButton=document.querySelector('.lightbox-close');
    if(!lightbox||!image||!media||!closeButton)return;
    var openingFrame=0;

    function clearMedia(){
      media.querySelectorAll('video').forEach(function(player){
        player.pause();
        player.removeAttribute('src');
        player.load();
      });
      media.querySelectorAll('iframe').forEach(function(frame){
        frame.src='about:blank';
        frame.remove();
      });
      media.replaceChildren();
      media.hidden=true;
    }

    function prepareLightbox(){
      cleanupLightbox();
      lightbox.classList.remove('is-open');
    }

    function cleanupLightbox(){
      if(openingFrame){cancelAnimationFrame(openingFrame);openingFrame=0;}
      clearMedia();
      image.removeAttribute('src');
      image.alt='';
      image.hidden=true;
      lightbox.classList.remove('video-open','is-open');
      if(status)status.textContent='';
    }

    function closeLightbox(){
      cleanupLightbox();
      if(lightbox.open)lightbox.close();
    }

    function showLightbox(){
      lightbox.showModal();
      openingFrame=requestAnimationFrame(function(){
        openingFrame=0;
        if(lightbox.open)lightbox.classList.add('is-open');
      });
    }

    document.querySelectorAll('.lightbox-trigger').forEach(function(button){
      button.addEventListener('click',function(){
        prepareLightbox();
        image.src=button.getAttribute('data-image');
        image.alt=button.getAttribute('data-alt')||'';
        image.hidden=false;
        showLightbox();
      });
    });

    document.querySelectorAll('.video-trigger').forEach(function(button){
      button.addEventListener('click',function(){
        prepareLightbox();
        var type=button.getAttribute('data-video-type');
        var source=button.getAttribute('data-video-src');
        var title=button.getAttribute('data-video-title')||'Video';
        if(!source)return;

        media.hidden=false;
        lightbox.classList.add('video-open');
        if(type==='local'){
          var player=document.createElement('video');
          player.controls=true;
          player.autoplay=true;
          player.muted=false;
          player.volume=1;
          player.playsInline=true;
          player.preload='auto';
          player.src=source;
          player.addEventListener('error',function(){
            if(lightbox.open&&status)status.textContent='This video could not be played. Check that the MP4 uses a browser-supported codec.';
          });
          media.appendChild(player);
          showLightbox();
          var playRequest=player.play();
          if(playRequest&&typeof playRequest.catch==='function'){
            playRequest.catch(function(error){
              if(error&&error.name==='AbortError')return;
              if(lightbox.open&&status)status.textContent='Playback could not start. Press Play in the video controls to try again.';
            });
          }
          return;
        }

        if(['youtube','drive','facebook'].indexOf(type)===-1)return;
        var frame=document.createElement('iframe');
        frame.title=title;
        frame.setAttribute('allow','autoplay; encrypted-media; picture-in-picture; fullscreen');
        frame.setAttribute('allowfullscreen','');
        frame.src=source;
        media.appendChild(frame);
        showLightbox();
      });
    });

    closeButton.addEventListener('click',closeLightbox);
    document.addEventListener('keydown',function(event){
      if(event.key==='Escape'&&lightbox.open)closeLightbox();
    });
    lightbox.addEventListener('click',function(event){
      if(event.target===lightbox)closeLightbox();
    });
    lightbox.addEventListener('cancel',function(event){
      event.preventDefault();
      closeLightbox();
    });
    lightbox.addEventListener('close',cleanupLightbox);
  }

  function initYoutubeThumbnails(){
    document.querySelectorAll('.youtube-thumb[data-fallback]').forEach(function(image){
      image.addEventListener('error',function(){
        var fallback=image.getAttribute('data-fallback');
        if(!fallback)return;
        image.removeAttribute('data-fallback');
        image.src=fallback;
      });
    });
  }

  function initRotatingText(){
    var element=document.getElementById('role-rotator');
    if(!element||reducedMotion)return;
    var roles=JSON.parse(element.getAttribute('data-roles')||'[]');
    if(!Array.isArray(roles)||roles.length<2)return;
    var index=0,position=roles[0].length,deleting=true;

    function typeNext(){
      if(document.hidden){window.setTimeout(typeNext,500);return;}
      var role=roles[index];
      if(deleting){
        position=Math.max(0,position-1);
        element.textContent=role.slice(0,position);
        if(position===0){
          deleting=false;
          index=(index+1)%roles.length;
          window.setTimeout(typeNext,320);
          return;
        }
        window.setTimeout(typeNext,38);
        return;
      }

      role=roles[index];
      position=Math.min(role.length,position+1);
      element.textContent=role.slice(0,position);
      if(position===role.length){
        deleting=true;
        window.setTimeout(typeNext,1500);
        return;
      }
      window.setTimeout(typeNext,62);
    }

    window.setTimeout(typeNext,1800);
  }

  function initHeroParallax(){
    var hero=document.getElementById('top');
    var photo=document.getElementById('photo-parallax');
    if(!hero||!photo||reducedMotion||!finePointer)return;
    var visible=!('IntersectionObserver' in window),frame=0;
    var glow=hero.querySelector('.photo-glow');
    var network=document.getElementById('net');
    var chips=hero.querySelectorAll('.tech-chip[data-depth]');
    var strength=parseFloat(getComputedStyle(hero).getPropertyValue('--hero-parallax-strength'));
    if(!isFinite(strength))strength=1;
    var target={x:0,y:0,scrollY:0};
    var current={x:0,y:0};

    function render(){
      frame=0;
      if(document.hidden||!visible)return;
      var easing=.1;
      current.x+=(target.x-current.x)*easing;
      current.y+=(target.y-current.y)*easing;
      var shiftX=current.x*strength;
      var shiftY=current.y*strength;
      photo.style.setProperty('--photo-x',(shiftX*12).toFixed(2)+'px');
      photo.style.setProperty('--photo-y',(target.scrollY+shiftY*8).toFixed(2)+'px');
      photo.style.setProperty('--tilt-x',(-shiftY*6).toFixed(2)+'deg');
      photo.style.setProperty('--tilt-y',(shiftX*6).toFixed(2)+'deg');
      hero.style.setProperty('--name-x',(-shiftX*6).toFixed(2)+'px');
      hero.style.setProperty('--name-y',(-shiftY*4).toFixed(2)+'px');
      hero.style.setProperty('--network-x',(shiftX*3).toFixed(2)+'px');
      hero.style.setProperty('--network-y',(shiftY*2).toFixed(2)+'px');
      if(glow){
        glow.style.setProperty('--glow-x',(-shiftX*7).toFixed(2)+'px');
        glow.style.setProperty('--glow-y',(-shiftY*5).toFixed(2)+'px');
      }
      chips.forEach(function(chip){
        var depth=parseFloat(chip.getAttribute('data-depth'))||1;
        chip.style.setProperty('--chip-x',(shiftX*depth*8).toFixed(2)+'px');
        chip.style.setProperty('--chip-y',(shiftY*depth*5).toFixed(2)+'px');
      });
      if(Math.abs(target.x-current.x)>.01||Math.abs(target.y-current.y)>.01){
        frame=requestAnimationFrame(render);
      }
    }
    function requestRender(){
      if(!frame&&visible&&!document.hidden)frame=requestAnimationFrame(render);
    }
    function updateScroll(){
      target.scrollY=Math.max(-28,Math.min(42,-hero.getBoundingClientRect().top*.07));
      requestRender();
    }
    window.addEventListener('scroll',updateScroll,{passive:true});
    window.addEventListener('resize',updateScroll);
    document.addEventListener('visibilitychange',requestRender);
    hero.addEventListener('pointermove',function(event){
      var rect=hero.getBoundingClientRect();
      var x=Math.max(-1,Math.min(1,((event.clientX-rect.left)/rect.width)*2-1));
      var y=Math.max(-1,Math.min(1,((event.clientY-rect.top)/rect.height)*2-1));
      target.x=x;
      target.y=y;
      requestRender();
    },{passive:true});
    hero.addEventListener('pointerleave',function(){
      target.x=target.y=0;
      requestRender();
    });
    if('IntersectionObserver' in window){
      var observer=new IntersectionObserver(function(entries){
        visible=entries.some(function(entry){return entry.isIntersecting;});
        if(visible)updateScroll();
        else if(frame){cancelAnimationFrame(frame);frame=0;}
      },{threshold:0});
      observer.observe(hero);
    }
    updateScroll();
  }

  function initCardTilt(){
    if(reducedMotion||!finePointer)return;
    document.querySelectorAll('.card').forEach(function(card){
      card.addEventListener('pointermove',function(event){
        var rect=card.getBoundingClientRect();
        var x=(event.clientX-rect.left)/rect.width-.5;
        var y=(event.clientY-rect.top)/rect.height-.5;
        card.style.setProperty('--tilt-x',(-y*3)+'deg');
        card.style.setProperty('--tilt-y',(x*3)+'deg');
      });
      card.addEventListener('pointerleave',function(){
        card.style.removeProperty('--tilt-x');
        card.style.removeProperty('--tilt-y');
      });
    });
  }

  function initScrollProgress(){
    var progress=document.getElementById('scroll-progress');
    if(!progress)return;
    var frame=0;
    function update(){
      if(frame)return;
      frame=requestAnimationFrame(function(){
        frame=0;
        var maxScroll=document.documentElement.scrollHeight-window.innerHeight;
        var amount=maxScroll>0?Math.max(0,Math.min(1,window.pageYOffset/maxScroll)):0;
        progress.style.transform='scaleX('+amount+')';
        progress.setAttribute('aria-valuenow',String(Math.round(amount*100)));
      });
    }
    window.addEventListener('scroll',update,{passive:true});
    window.addEventListener('resize',update);
    update();
  }

  function initActiveNavigation(){
    var nav=document.querySelector('.top .pill');
    var indicator=nav&&nav.querySelector('.nav-indicator');
    var links=document.querySelectorAll('.top .pill a[href^="#"]');
    var targets=Array.prototype.map.call(links,function(link){
      return document.querySelector(link.getAttribute('href'));
    }).filter(Boolean);
    if(!nav||!links.length||!targets.length)return;

    function updateIndicator(){
      var active=nav.querySelector('a.on');
      if(!indicator||!active)return;
      indicator.style.setProperty('--indicator-x',active.offsetLeft+'px');
      indicator.style.setProperty('--indicator-width',active.offsetWidth+'px');
    }
    function update(){
      var marker=window.innerHeight*.4;
      var activeTarget=targets[0];
      targets.forEach(function(target){
        if(target.getBoundingClientRect().top<=marker)activeTarget=target;
      });
      var pageHeight=Math.max(document.documentElement.scrollHeight,document.body.scrollHeight);
      if(window.innerHeight+window.pageYOffset>=pageHeight-2)activeTarget=targets[targets.length-1];
      links.forEach(function(link){
        var active=link.getAttribute('href')==='#'+activeTarget.id;
        link.classList.toggle('on',active);
        if(active)link.setAttribute('aria-current','location');
        else link.removeAttribute('aria-current');
      });
      updateIndicator();
    }
    window.addEventListener('scroll',update,{passive:true});
    window.addEventListener('resize',update);
    update();
    window.addEventListener('load',updateIndicator);
    if(document.fonts&&document.fonts.ready){
      document.fonts.ready.then(updateIndicator);
    }
    if('IntersectionObserver' in window){
      var observer=new IntersectionObserver(update,{rootMargin:'-40% 0px -40% 0px',threshold:0});
      targets.forEach(function(target){observer.observe(target);});
    }
  }

  revealOnScroll();
  initNetworkAnimation();
  initCreativeFilters();
  initYoutubeThumbnails();
  initLightbox();
  initRotatingText();
  initHeroParallax();
  initCardTilt();
  initScrollProgress();
  initActiveNavigation();
})();
