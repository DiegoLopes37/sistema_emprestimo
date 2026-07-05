    </main>
</div>

<div class="modal-overlay" id="modalExcluir">
    <div class="modal">
        <p class="modal-title">Confirmar exclusão</p>
        <p class="modal-body" id="modalMsg">Tem certeza que deseja excluir este item?</p>
        <div class="modal-actions">
            <button class="btn btn-ghost" onclick="fecharModal()">Cancelar</button>
            <a href="#" class="btn btn-danger" id="modalConfirm">
                <i class="ti ti-trash"></i> Excluir
            </a>
        </div>
    </div>
</div>

<script>
const sidebar = document.getElementById('sidebar');
const hamburger = document.getElementById('hamburger');
const overlay = document.createElement('div');
overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:99;display:none';
document.body.appendChild(overlay);

hamburger?.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
});
overlay.addEventListener('click', () => {
    sidebar.classList.remove('open');
    overlay.style.display = 'none';
});

function confirmarExclusao(url, msg) {
    document.getElementById('modalMsg').textContent = msg || 'Tem certeza que deseja excluir este item?';
    document.getElementById('modalConfirm').href = url;
    document.getElementById('modalExcluir').classList.add('open');
}
function fecharModal() {
    document.getElementById('modalExcluir').classList.remove('open');
}

document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity .4s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 400);
    }, 4000);
});
</script>
</body>
</html>
