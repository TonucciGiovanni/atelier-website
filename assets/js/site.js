(function(){
  'use strict';

  const menuButton=document.querySelector('.menu-toggle');
  const navigation=document.querySelector('.site-nav');

  if(menuButton&&navigation){
    const setMenu=function(open){
      navigation.classList.toggle('open',open);
      menuButton.setAttribute('aria-expanded',String(open));
      menuButton.textContent=open?'Close':'Menu';
    };
    menuButton.addEventListener('click',function(){
      setMenu(!navigation.classList.contains('open'));
    });
    navigation.querySelectorAll('a').forEach(function(link){
      link.addEventListener('click',function(){setMenu(false);});
    });
    document.addEventListener('keydown',function(event){
      if(event.key==='Escape' && navigation.classList.contains('open')){
        setMenu(false);
        menuButton.focus();
      }
    });
  }

  const symbols={
    USD:'$',
    GBP:'£',
    EUR:'€',
    ZAR:'R'
  };

  const roundSteps={
    USD:25,
    GBP:25,
    EUR:25,
    ZAR:100
  };

  const defaultRates={USD:130.14,GBP:170.82,EUR:142.89,ZAR:7.48};

  const projectTypes={
    website:50000,
    commerce:135000,
    redesign:50000,
    mobile:null,
    seo:null,
    unsure:null
  };

  const projectLabels={
    website:'Business Website',
    commerce:'E-commerce',
    redesign:'Website Redesign',
    mobile:'Mobile App Development',
    seo:'SEO or Marketing',
    unsure:'Not sure yet'
  };

  const pageLabels={
    '0':'1–3 pages',
    '15000':'4–6 pages',
    '30000':'7+ pages'
  };

  const addonLabels={
    copywriting:'Copywriting',
    seo:'SEO & Analytics',
    marketing:'Launch Marketing'
  };

  const supportedCurrencies=['USD','GBP','EUR','ZAR'];

  const readPreference=function(key,fallback){
    try{
      return localStorage.getItem(key)||fallback;
    }catch(error){
      return fallback;
    }
  };

  const writePreference=function(key,value){
    try{
      localStorage.setItem(key,value);
    }catch(error){
      // The controls still work when browser storage is unavailable.
    }
  };

  const setSelected=function(button,selected){
    button.classList.toggle('active',selected);
    button.setAttribute('aria-pressed',String(selected));
  };

  let currency=readPreference('atelierCurrency','USD');

  if(!supportedCurrencies.includes(currency)){
    currency='USD';
    writePreference('atelierCurrency',currency);
  }

  let projectType=readPreference('atelierProjectType','website');

  if(!Object.prototype.hasOwnProperty.call(projectTypes,projectType)){
    projectType='website';
  }

  let pages=Number(readPreference('atelierPages','0'));

  if(!Object.prototype.hasOwnProperty.call(pageLabels,String(pages))){
    pages=0;
  }

  let activeAddons=[];

  try{
    const savedAddons=JSON.parse(readPreference('atelierAddons','[]'));

    if(Array.isArray(savedAddons)){
      activeAddons=savedAddons.filter(function(key){
        return Object.prototype.hasOwnProperty.call(addonLabels,key);
      });
    }
  }catch(error){
    activeAddons=[];
  }

  const format=function(baseAmount,selectedCurrency){
    const rates=window.atelierData&&window.atelierData.rates
      ? window.atelierData.rates
      : {};

    const configuredRate=Number(rates[selectedCurrency]);
    const rate=Number.isFinite(configuredRate)&&configuredRate>0
      ? configuredRate
      : defaultRates[selectedCurrency];
    const step=roundSteps[selectedCurrency]||1;
    const value=Math.ceil((baseAmount/rate)/step)*step;

    return symbols[selectedCurrency]+value.toLocaleString('en-US');
  };

  document.querySelectorAll('[data-estimator]').forEach(function(root){
    const result=root.querySelector('[data-estimate]');
    const projectTypeFields=document.querySelectorAll('select[name="project_type"]');

    const syncProjectTypeFields=function(){
      projectTypeFields.forEach(function(select){
        select.value=projectLabels[projectType];
      });
    };

    const update=function(){
      const typeValue=projectTypes[projectType];
      const needsScopeReview=typeValue===null;

      root.querySelectorAll('[data-currency]').forEach(function(button){
        setSelected(button,button.dataset.currency===currency);
      });

      root.querySelectorAll('[data-type]').forEach(function(button){
        setSelected(button,button.dataset.type===projectType);
      });

      root.querySelectorAll('[data-pages]').forEach(function(button){
        button.disabled=needsScopeReview;
        setSelected(
          button,
          !needsScopeReview && button.dataset.pages===String(pages)
        );
      });

      root.querySelectorAll('[data-addon]').forEach(function(button){
        setSelected(button,activeAddons.includes(button.dataset.addonKey));
      });

      if(needsScopeReview){
        result.textContent='Scope review required';
      }else{
        let total=typeValue+pages;

        activeAddons.forEach(function(key){
          const button=root.querySelector(
            '[data-addon-key="'+key+'"]'
          );

          if(button){
            total+=Number(button.dataset.addon);
          }
        });

        result.textContent=
          format(total,currency)+
          ' – '+
          format(Math.round(total*1.25),currency);
      }

      document.querySelectorAll('[data-estimate-field]').forEach(function(field){
        field.value=result.textContent;
      });

      document.querySelectorAll('select[name="currency"]').forEach(function(select){
        select.value=currency;
      });

      document.querySelectorAll('[data-page-range-field]').forEach(function(field){
        field.value=needsScopeReview
          ? 'Not applicable'
          : pageLabels[String(pages)];
      });

      const selectedAddonLabels=activeAddons
        .map(function(key){
          return addonLabels[key];
        })
        .filter(Boolean);

      document.querySelectorAll('[data-addons-field]').forEach(function(field){
        field.value=selectedAddonLabels.length
          ? selectedAddonLabels.join(', ')
          : 'None';
      });
    };

    root.querySelectorAll('[data-currency]').forEach(function(button){
      button.addEventListener('click',function(){
        currency=button.dataset.currency;
        writePreference('atelierCurrency',currency);
        update();
      });
    });

    root.querySelectorAll('[data-type]').forEach(function(button){
      button.addEventListener('click',function(){
        projectType=button.dataset.type;
        writePreference('atelierProjectType',projectType);
        syncProjectTypeFields();
        update();
      });
    });

    root.querySelectorAll('[data-pages]').forEach(function(button){
      button.addEventListener('click',function(){
        pages=Number(button.dataset.pages);
        writePreference('atelierPages',String(pages));
        update();
      });
    });

    root.querySelectorAll('[data-addon]').forEach(function(button){
      button.addEventListener('click',function(){
        const key=button.dataset.addonKey;

        if(activeAddons.includes(key)){
          activeAddons=activeAddons.filter(function(item){
            return item!==key;
          });
        }else{
          activeAddons.push(key);
        }

        writePreference(
          'atelierAddons',
          JSON.stringify(activeAddons)
        );

        update();
      });
    });

    document.querySelectorAll('select[name="currency"]').forEach(function(select){
      select.value=currency;

      select.addEventListener('change',function(){
        currency=select.value;
        writePreference('atelierCurrency',currency);
        update();
      });
    });

    projectTypeFields.forEach(function(select){
      select.addEventListener('change',function(){
        const matchingType=Object.keys(projectLabels).find(function(key){
          return projectLabels[key]===select.value;
        });

        if(matchingType){
          projectType=matchingType;
          writePreference('atelierProjectType',projectType);
          update();
        }
      });
    });

    syncProjectTypeFields();
    update();
  });

    const projectForm=document.querySelector(
    '[data-project-form]'
  );

  if(projectForm){
    const submitButton=projectForm.querySelector(
      '[data-project-submit]'
    );

    const originalSubmitText=submitButton
      ? submitButton.textContent
      : '';

    const resetSubmitButton=function(){
      if(!submitButton){
        return;
      }

      submitButton.disabled=false;
      submitButton.removeAttribute('aria-busy');
      submitButton.textContent=originalSubmitText;
    };

    projectForm.addEventListener('submit',function(){
      if(!projectForm.checkValidity()||!submitButton){
        return;
      }

      submitButton.disabled=true;
      submitButton.setAttribute('aria-busy','true');
      submitButton.textContent=submitButton.dataset.loadingText||'Sending your brief...';
    });

    window.addEventListener(
      'pageshow',
      resetSubmitButton
    );
  }
  
  const inquiryModalBackdrop=document.querySelector(
    '[data-inquiry-modal]'
  );

  if(inquiryModalBackdrop){
    const inquiryModal=inquiryModalBackdrop.querySelector(
      '.inquiry-modal'
    );

    const closeControls=inquiryModalBackdrop.querySelectorAll(
      '[data-inquiry-close]'
    );

    const focusableControls=inquiryModalBackdrop.querySelectorAll(
      'a[href],button:not([disabled])'
    );

    let modalClosing=false;

    const closeInquiryModal=function(){
      if(modalClosing){
        return;
      }

      modalClosing=true;
      document.removeEventListener('keydown',handleModalKeydown);
      inquiryModalBackdrop.inert=true;
      inquiryModalBackdrop.classList.add('is-closing');
      document.body.classList.remove('inquiry-modal-open');

      const cleanUrl=new URL(window.location.href);
      cleanUrl.searchParams.delete('inquiry');

      window.history.replaceState(
        {},
        document.title,
        cleanUrl.toString()
      );

      const returnFocus=projectForm
        ? projectForm.querySelector('[data-project-submit]')
        : null;

      if(returnFocus){
        returnFocus.focus({preventScroll:true});
      }

      window.setTimeout(function(){
        inquiryModalBackdrop.remove();
      },180);
    };

    document.body.classList.add('inquiry-modal-open');

    window.requestAnimationFrame(function(){
      inquiryModal.focus();
    });

    closeControls.forEach(function(control){
      control.addEventListener('click',function(event){
        event.preventDefault();
        closeInquiryModal();
      });
    });

    inquiryModalBackdrop.addEventListener('click',function(event){
      if(event.target===inquiryModalBackdrop){
        closeInquiryModal();
      }
    });

    function handleModalKeydown(event){
      if(event.key==='Escape'){
        event.preventDefault();
        closeInquiryModal();
        return;
      }

      if(event.key!=='Tab' || focusableControls.length===0){
        return;
      }

      const firstControl=focusableControls[0];
      const lastControl=focusableControls[focusableControls.length-1];
      const active=document.activeElement;
      const onDialog=active===inquiryModal;
      const outsideDialog=!inquiryModal.contains(active);

      if(event.shiftKey && (onDialog || outsideDialog || active===firstControl)){
        event.preventDefault();
        lastControl.focus();
      }else if(!event.shiftKey && (onDialog || outsideDialog || active===lastControl)){
        event.preventDefault();
        firstControl.focus();
      }
    }

    document.addEventListener('keydown',handleModalKeydown);
  }

  
})();

