// Navegação entre páginas (para abas ainda usando hash)
document.querySelectorAll('.nav-links button').forEach(btn=>{
    btn.addEventListener('click', function(){
        const tabId = this.getAttribute('aria-controls');
        window.location.href = tabId+'.php';
    });
});

// Carregar planos via fetch
function carregarPlanos(containerId){
    const container = document.getElementById(containerId);
    fetch('api/planos.php')
    .then(res => res.json())
    .then(planos => {
        container.innerHTML = '';
        planos.forEach(plano=>{
            const card = document.createElement('div');
            card.className = 'col-md-4';
            card.innerHTML = `
            <div class="card mb-4 shadow-sm">
                <img src="${plano.imagem}" class="card-img-top" alt="${plano.titulo}">
                <div class="card-body">
                    <h5 class="card-title">${plano.titulo}</h5>
                    <p class="card-text">${plano.descricao_curta}</p>
                    <p class="card-text"><strong>R$ ${plano.valor.toFixed(2)}</strong></p>
                    <a href="plano.php?id=${plano.id}" class="btn btn-primary">Mais informações</a>
                </div>
            </div>`;
            container.appendChild(card);
        });
    });
}
