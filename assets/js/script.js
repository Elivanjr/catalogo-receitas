document.addEventListener('DOMContentLoaded', () => {

  const modalLeitura = document.getElementById('modalLeitura');
  if (modalLeitura) {
    modalLeitura.addEventListener('show.bs.modal', (evento) => {
      const botao = evento.relatedTarget;
      if (!botao) return;

      document.getElementById('leituraTitulo').textContent = botao.dataset.titulo || '';
      document.getElementById('leituraCategoria').textContent = botao.dataset.categoria || '';
      document.getElementById('leituraTempo').textContent = botao.dataset.tempo || '';
      document.getElementById('leituraModo').textContent = botao.dataset.modo || '';

      const lista = document.getElementById('leituraIngredientes');
      lista.replaceChildren();
      (botao.dataset.ingredientes || '')
        .split(/\r?\n/)
        .map((linha) => linha.trim().replace(/^[-•*]\s*/, ''))
        .filter(Boolean)
        .forEach((linha) => {
          const item = document.createElement('li');
          item.textContent = linha;
          lista.appendChild(item);
        });
    });
  }

  const modalExcluir = document.getElementById('modalExcluir');
  if (modalExcluir) {
    modalExcluir.addEventListener('show.bs.modal', (evento) => {
      const botao = evento.relatedTarget;
      if (!botao) return;
      document.getElementById('excluirId').value = botao.dataset.id || '';
      document.getElementById('excluirNome').textContent = botao.dataset.titulo || '';
    });
  }

  document.querySelectorAll('form.needs-validation').forEach((form) => {
    form.addEventListener('submit', (evento) => {
      if (!form.checkValidity()) {
        evento.preventDefault();
        evento.stopPropagation();
      }
      form.classList.add('was-validated');
    });
  });

  document.querySelectorAll('[data-confirma]').forEach((campo) => {
    const original = document.querySelector(campo.dataset.confirma);
    if (!original) return;
    const validar = () => campo.setCustomValidity(campo.value !== original.value ? 'As senhas não coincidem.' : '');
    campo.addEventListener('input', validar);
    original.addEventListener('input', validar);
  });

  const botoesFiltro = document.querySelectorAll('[data-filtro]');
  const colunas = document.querySelectorAll('.receita-col');
  botoesFiltro.forEach((botao) => {
    botao.addEventListener('click', () => {
      const filtro = botao.dataset.filtro;
      botoesFiltro.forEach((b) => b.classList.toggle('active', b === botao));
      colunas.forEach((col) => {
        col.classList.toggle('d-none', filtro !== 'todas' && col.dataset.categoria !== filtro);
      });
    });
  });

  document.querySelectorAll('[data-toggle-senha]').forEach((botao) => {
    botao.addEventListener('click', () => {
      const campo = document.querySelector(botao.dataset.toggleSenha);
      const icone = botao.querySelector('i');
      const mostrar = campo.type === 'password';
      campo.type = mostrar ? 'text' : 'password';
      icone.className = mostrar ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
  });

  document.querySelectorAll('.alert[data-auto-dismiss="1"]').forEach((alerta) => {
    setTimeout(() => bootstrap.Alert.getOrCreateInstance(alerta).close(), 5000);
  });

  const url = new URL(window.location.href);
  if (url.searchParams.has('sucesso') || url.searchParams.has('erro')) {
    url.searchParams.delete('sucesso');
    url.searchParams.delete('erro');
    window.history.replaceState(null, '', url.pathname + url.search);
  }
});