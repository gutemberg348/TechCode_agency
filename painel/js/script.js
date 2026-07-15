menuLateral();
menuToggle();
clickImg();
deleteDepoimento();
pagamentoCliente();
pagamentoManutencao();
tipoManutencao();
filtroProjetoHospedagem();
maintenancePaymentModal();
crmModals();
taskFullscreen();
pipelineBoard();

function menuLateral(){
    const container = document.querySelector('.box-container');
    const menu = document.querySelector('.menu-aside');
    const button = document.querySelector('.icon-menu');
    const backdrop = document.querySelector('.sidebar-backdrop');
    const header = document.querySelector('header.header');
    const content = document.querySelector('.content');

    if(!container || !menu || !button){
        return;
    }

    const mobileQuery = window.matchMedia('(max-width: 990px)');
    let mobileOpen = false;
    let desktopCollapsed = false;

    try{
        desktopCollapsed = localStorage.getItem('techcode-sidebar-collapsed') === '1';
    }catch(error){
        desktopCollapsed = false;
    }

    function syncSidebar(){
        const isMobile = mobileQuery.matches;
        const isOpen = isMobile ? mobileOpen : !desktopCollapsed;
        const menuHidden = !isOpen;

        container.classList.toggle('sidebar-open', isMobile && mobileOpen);
        container.classList.toggle('sidebar-closed', !isMobile && desktopCollapsed);
        document.body.classList.toggle('panel-menu-open', isMobile && mobileOpen);
        button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        button.setAttribute('aria-label', isOpen ? 'Recolher menu lateral' : 'Abrir menu lateral');
        menu.setAttribute('aria-hidden', menuHidden ? 'true' : 'false');
        menu.inert = menuHidden;

        if(header){
            header.inert = isMobile && mobileOpen;
        }
        if(content){
            content.inert = isMobile && mobileOpen;
        }

        if(backdrop){
            backdrop.tabIndex = isMobile && mobileOpen ? 0 : -1;
        }
    }

    function closeMobileSidebar(returnFocus){
        if(!mobileQuery.matches || !mobileOpen){
            return;
        }
        mobileOpen = false;
        syncSidebar();
        if(returnFocus){
            button.focus();
        }
    }

    button.addEventListener('click', function(){
        if(mobileQuery.matches){
            mobileOpen = !mobileOpen;
        }else{
            desktopCollapsed = !desktopCollapsed;
            try{
                localStorage.setItem('techcode-sidebar-collapsed', desktopCollapsed ? '1' : '0');
            }catch(error){
                // The menu still works when browser storage is unavailable.
            }
        }
        syncSidebar();

        if(mobileOpen){
            const activeLink = menu.querySelector('a.is-active') || menu.querySelector('a');
            window.setTimeout(function(){
                activeLink?.focus();
            }, 220);
        }
    });

    backdrop?.addEventListener('click', function(){
        closeMobileSidebar(true);
    });

    menu.querySelectorAll('a').forEach(function(link){
        link.addEventListener('click', function(){
            closeMobileSidebar(false);
        });
    });

    document.addEventListener('keydown', function(event){
        if(event.key === 'Escape'){
            closeMobileSidebar(true);
        }
    });

    function handleBreakpointChange(){
        mobileOpen = false;
        syncSidebar();
    }

    if(typeof mobileQuery.addEventListener === 'function'){
        mobileQuery.addEventListener('change', handleBreakpointChange);
    }else{
        mobileQuery.addListener(handleBreakpointChange);
    }

    syncSidebar();
}
function menuToggle(){
    let buttons = document.querySelectorAll(".menu-items h2");
    let ul = document.querySelectorAll('.menu-items ul');

    ul.forEach((list,index)=>{
        if(list.querySelector('.active-main')){
            list.classList.add('open');
            buttons[index]?.classList.add('open');
        }
    });

    buttons.forEach((item,index)=>{
        item.addEventListener('click',()=>{
            ul[index].classList.toggle('open');
            item.classList.toggle('open');
        });
    });
}
function clickImg(){
    let img = document.querySelector('.header .img-user');
    let miniBox = document.querySelector('.click-img');

    if(img && miniBox){
        img.addEventListener('click',()=>{
            miniBox.classList.toggle('block');
        })
    }
}
function deleteDepoimento(){
    let btn = document.querySelectorAll('.excluir');

    btn.forEach((item)=>{
        item.addEventListener('click',(e)=>{
            var conf = confirm('Deseja Excluir este Registro');
            if(conf == true) {
                return true;
            }
            else {
                e.preventDefault();
            }
        })
    })
    

}

function pagamentoCliente(){
    let modelo = document.querySelector('select[name="modelo_pagamento"]');
    let valor = document.querySelector('input[name="valor_mensalidade"]');
    let vencimento = document.querySelector('input[name="vencimento_mensalidade"]');

    if(!modelo || !valor || !vencimento){
        return;
    }

    function toggleMensalidade(){
        let mensalidade = modelo.value === 'mensalidade';
        valor.disabled = !mensalidade;
        vencimento.disabled = !mensalidade;
        valor.closest('.form-single').classList.toggle('is-disabled',!mensalidade);
        vencimento.closest('.form-single').classList.toggle('is-disabled',!mensalidade);

        if(!mensalidade){
            valor.value = '';
            vencimento.value = '';
        }
    }

    modelo.addEventListener('change',toggleMensalidade);
    toggleMensalidade();
}

function pagamentoManutencao(){
    let modelo = document.querySelector('select[name="modelo_cobranca"]');
    let valor = document.querySelector('input[name="valor"]');

    if(!modelo || !valor){
        return;
    }

    function toggleCobranca(){
        let paga = modelo.value === 'paga';
        valor.disabled = !paga;
        valor.closest('.form-single').classList.toggle('is-disabled',!paga);

        if(!paga){
            valor.value = '';
        }
    }

    modelo.addEventListener('change',toggleCobranca);
    toggleCobranca();
}

function tipoManutencao(){
    let recorrencia = document.querySelector('select[name="recorrencia"]');
    let proximaCobranca = document.querySelector('input[name="proxima_cobranca"]');
    let prazoEntrega = document.querySelector('input[name="prazo_entrega"]');

    if(!recorrencia || !proximaCobranca || !prazoEntrega){
        return;
    }

    function toggleRecorrencia(){
        let mensal = recorrencia.value === 'mensal';
        proximaCobranca.disabled = !mensal;
        prazoEntrega.disabled = mensal;
        proximaCobranca.closest('.form-single').classList.toggle('is-disabled',!mensal);
        prazoEntrega.closest('.form-single').classList.toggle('is-disabled',mensal);

        if(mensal){
            prazoEntrega.value = '';
        }else{
            proximaCobranca.value = '';
        }
    }

    recorrencia.addEventListener('change',toggleRecorrencia);
    toggleRecorrencia();
}

function maintenancePaymentModal(){
    const modal = document.getElementById('maintenancePaymentModal');
    if(!modal){
        return;
    }

    const idField = modal.querySelector('[data-payment-id]');
    const titleField = modal.querySelector('[data-payment-title]');
    const clientField = modal.querySelector('[data-payment-client]');
    const dueField = modal.querySelector('[data-payment-due]');
    const dateField = modal.querySelector('input[name="data_pagamento"]');
    const nextField = modal.querySelector('[data-payment-next]');

    function formatDate(value){
        if(!value || !/^\d{4}-\d{2}-\d{2}$/.test(value)){
            return '-';
        }
        const parts = value.split('-');
        return parts[2] + '/' + parts[1] + '/' + parts[0];
    }

    function refreshNext(){
        if(!dateField || !nextField || !dateField.value){
            if(nextField){
                nextField.textContent = 'Informe a data do pagamento';
            }
            return;
        }
        const parts = dateField.value.split('-').map(Number);
        const next = new Date(parts[0],parts[1] - 1,parts[2],12,0,0);
        next.setMonth(next.getMonth() + 1);
        const value = next.getFullYear() + '-' + String(next.getMonth() + 1).padStart(2,'0') + '-' + String(next.getDate()).padStart(2,'0');
        nextField.textContent = formatDate(value);
    }

    document.querySelectorAll('[data-maintenance-payment]').forEach((button)=>{
        button.addEventListener('click',()=>{
            if(idField){ idField.value = button.dataset.id || '0'; }
            if(titleField){ titleField.textContent = button.dataset.title || 'Manutencao'; }
            if(clientField){ clientField.textContent = button.dataset.client || 'Sem cliente'; }
            if(dueField){ dueField.textContent = formatDate(button.dataset.due); }
            if(dateField){ dateField.value = ''; }
            refreshNext();
        });
    });

    if(dateField){
        dateField.addEventListener('input',refreshNext);
        refreshNext();
    }
}

function filtroProjetoHospedagem(){
    let cliente = document.querySelector('[data-host-client-select]');
    let projeto = document.querySelector('[data-host-project-select]');

    if(!cliente || !projeto){
        return;
    }

    function filtrarProjetos(){
        let clienteId = cliente.value;
        let selecionadoVisivel = true;

        projeto.querySelectorAll('option').forEach((option)=>{
            let optionCliente = option.getAttribute('data-client-id');
            let visivel = option.value === '' || optionCliente === '' || optionCliente === clienteId;
            option.hidden = !visivel;

            if(option.selected && !visivel){
                selecionadoVisivel = false;
            }
        });

        if(!selecionadoVisivel){
            projeto.value = '';
        }
    }

    cliente.addEventListener('change',filtrarProjetos);
    filtrarProjetos();
}

function crmModals(){
    let openButtons = document.querySelectorAll('[data-modal-open]');
    let modals = document.querySelectorAll('.crm-modal');

    if(openButtons.length === 0 || modals.length === 0){
        return;
    }

    if(document.querySelector('.crm-modal.is-open')){
        document.body.classList.add('modal-open');
    }

    function openModal(id){
        let modal = document.getElementById(id);
        if(!modal){
            return;
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden','false');
        document.body.classList.add('modal-open');

        let focusable = modal.querySelector('input:not([type="hidden"]), textarea, select, button, a');
        if(focusable){
            setTimeout(()=>focusable.focus(),60);
        }
    }

    function closeModal(modal){
        if(!modal){
            return;
        }

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden','true');

        if(!document.querySelector('.crm-modal.is-open')){
            document.body.classList.remove('modal-open');
        }
    }

    openButtons.forEach((button)=>{
        button.addEventListener('click',()=>{
            openModal(button.getAttribute('data-modal-open'));
        });
    });

    document.addEventListener('click',(event)=>{
        let closeButton = event.target.closest('[data-modal-close]');
        if(!closeButton){
            return;
        }

        let modal = closeButton.closest('.crm-modal');
        closeModal(modal);
    });

    document.addEventListener('keydown',(event)=>{
        if(event.key !== 'Escape'){
            return;
        }

        let modal = document.querySelector('.crm-modal.is-open');
        if(modal){
            closeModal(modal);
        }
    });
}

function taskFullscreen(){
    let button = document.querySelector('[data-toggle-fullscreen]');

    if(!button){
        return;
    }

    function renderButton(){
        let active = document.body.classList.contains('task-fullscreen-mode');
        button.innerHTML = active ? '<i class="fas fa-compress"></i> Sair da tela cheia' : '<i class="fas fa-expand"></i> Tela cheia';
    }

    button.addEventListener('click',()=>{
        document.body.classList.toggle('task-fullscreen-mode');
        renderButton();
    });

    document.addEventListener('keydown',(event)=>{
        if(event.key === 'Escape' && document.body.classList.contains('task-fullscreen-mode') && !document.querySelector('.crm-modal.is-open')){
            document.body.classList.remove('task-fullscreen-mode');
            renderButton();
        }
    });

    renderButton();
}

function pipelineBoard(){
    const board = document.querySelector('[data-pipeline-board]');
    if(!board){
        return;
    }

    const state = document.querySelector('[data-pipeline-state]');
    const search = document.querySelector('[data-pipeline-search]');
    const filters = document.querySelectorAll('[data-pipeline-filter]');
    let draggedCard = null;
    let activeFilter = 'todos';

    function setState(type,message){
        if(!state){
            return;
        }
        state.className = 'pipeline-save-state ' + type;
        state.innerHTML = '<i class="fas ' + (type === 'is-saving' ? 'fa-circle-notch fa-spin' : (type === 'is-error' ? 'fa-exclamation-circle' : 'fa-cloud')) + '"></i> ' + message;
    }

    function refreshCounts(){
        board.querySelectorAll('[data-pipeline-stage]').forEach((column)=>{
            const count = column.querySelectorAll('[data-pipeline-card]:not(.is-filtered)').length;
            const badge = column.querySelector('[data-stage-count]');
            if(badge){
                badge.textContent = count;
            }
        });
    }

    function applyFilters(){
        const term = search ? search.value.trim().toLowerCase() : '';
        board.querySelectorAll('[data-pipeline-card]').forEach((card)=>{
            const matchesType = activeFilter === 'todos' || card.dataset.type === activeFilter;
            const matchesSearch = term === '' || (card.dataset.search || '').includes(term);
            card.classList.toggle('is-filtered',!(matchesType && matchesSearch));
        });
        refreshCounts();
    }

    function updateTaskStage(card,etapa){
        if(card.dataset.type !== 'tarefa'){
            return;
        }

        const labels = {
            pendente:'pendente',
            andamento:'andamento',
            concluida:'concluida'
        };
        const classes = {
            pendente:'neutral',
            andamento:'warning',
            concluida:'success'
        };
        const badge = card.querySelector('[data-task-status-badge]');
        if(badge){
            badge.classList.remove('neutral','warning','success','danger');
            badge.classList.add(classes[etapa] || 'neutral');
            badge.textContent = labels[etapa] || etapa;
        }
        card.classList.toggle('done',etapa === 'concluida');
    }

    async function savePosition(card,dropzone){
        const column = dropzone.closest('[data-pipeline-stage]');
        const etapa = column.dataset.pipelineStage;
        const positions = Array.from(dropzone.querySelectorAll('[data-pipeline-card]')).map((item)=>item.dataset.type + ':' + item.dataset.id);
        const form = new FormData();
        form.append('tipo',card.dataset.type);
        form.append('id',card.dataset.id);
        form.append('etapa',etapa);
        form.append('posicoes',JSON.stringify(positions));

        const selector = card.querySelector('.pipeline-stage-select');
        if(selector){
            selector.value = etapa;
        }
        updateTaskStage(card,etapa);
        refreshCounts();
        setState('is-saving','Salvando movimento');

        try{
            const response = await fetch(board.dataset.endpoint,{method:'POST',body:form,credentials:'same-origin'});
            const result = await response.json();
            if(!response.ok || !result.ok){
                throw new Error(result.message || 'Falha ao salvar');
            }
            setState('is-saved','Tudo salvo');
        }catch(error){
            setState('is-error','Erro ao salvar. Atualize a pagina.');
        }
    }

    function cardAfterY(dropzone,y){
        const cards = Array.from(dropzone.querySelectorAll('[data-pipeline-card]:not(.is-dragging):not(.is-filtered)'));
        return cards.reduce((closest,card)=>{
            const box = card.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            return offset < 0 && offset > closest.offset ? {offset,element:card} : closest;
        },{offset:Number.NEGATIVE_INFINITY,element:null}).element;
    }

    board.querySelectorAll('[data-pipeline-card]').forEach((card)=>{
        card.addEventListener('dragstart',()=>{
            draggedCard = card;
            card.classList.add('is-dragging');
        });
        card.addEventListener('dragend',()=>{
            card.classList.remove('is-dragging');
            draggedCard = null;
            board.querySelectorAll('[data-pipeline-dropzone]').forEach(zone=>zone.classList.remove('is-over'));
        });

        const selector = card.querySelector('.pipeline-stage-select');
        if(selector){
            selector.addEventListener('change',()=>{
                const destination = board.querySelector('[data-pipeline-stage="' + selector.value + '"] [data-pipeline-dropzone]');
                if(destination){
                    destination.appendChild(card);
                    savePosition(card,destination);
                }
            });
        }
    });

    board.querySelectorAll('[data-pipeline-dropzone]').forEach((dropzone)=>{
        dropzone.addEventListener('dragover',(event)=>{
            event.preventDefault();
            if(!draggedCard){
                return;
            }
            dropzone.classList.add('is-over');
            const after = cardAfterY(dropzone,event.clientY);
            if(after){
                dropzone.insertBefore(draggedCard,after);
            }else{
                dropzone.appendChild(draggedCard);
            }
        });
        dropzone.addEventListener('dragleave',(event)=>{
            if(!dropzone.contains(event.relatedTarget)){
                dropzone.classList.remove('is-over');
            }
        });
        dropzone.addEventListener('drop',(event)=>{
            event.preventDefault();
            dropzone.classList.remove('is-over');
            if(draggedCard){
                savePosition(draggedCard,dropzone);
            }
        });
    });

    filters.forEach((button)=>{
        button.addEventListener('click',()=>{
            filters.forEach(item=>item.classList.remove('is-active'));
            button.classList.add('is-active');
            activeFilter = button.dataset.pipelineFilter;
            applyFilters();
        });
    });

    if(search){
        search.addEventListener('input',applyFilters);
    }

    refreshCounts();
}


