
const campoImagens = document.getElementById('imagens');
const nomeArquivos = document.getElementById('nome-arquivos');
const previewImagens = document.getElementById('preview-imagens');

if (campoImagens && nomeArquivos && previewImagens) {
    let urlsImagens = [];

    campoImagens.addEventListener('change', function () {
        const arquivos = Array.from(this.files);

        // Limpa as prévias anteriores
        urlsImagens.forEach(url => URL.revokeObjectURL(url));
        urlsImagens = [];
        previewImagens.innerHTML = '';

        if (arquivos.length === 0) {
            nomeArquivos.textContent = 'Nenhuma imagem selecionada.';
            return;
        }

        if (arquivos.length > 5) {
            alert('Você pode selecionar no máximo 5 imagens.');
            this.value = '';
            nomeArquivos.textContent = 'Nenhuma imagem selecionada.';
            return;
        }

        nomeArquivos.textContent = arquivos.length === 1
            ? '1 imagem selecionada.'
            : arquivos.length + ' imagens selecionadas.';

        arquivos.forEach(arquivo => {
            const url = URL.createObjectURL(arquivo);
            urlsImagens.push(url);

            const imagem = document.createElement('img');
            imagem.src = url;
            imagem.alt = 'Prévia de ' + arquivo.name;
            imagem.classList.add('miniatura-imagem');

            previewImagens.appendChild(imagem);
        });
    });
}


// Galeria da página de produto: clicar na miniatura troca a foto principal
document.querySelectorAll('[data-galeria-miniatura]').forEach(function (botao) {
    botao.addEventListener('click', function () {
        const principal = document.getElementById('imagem-principal');

        if (principal) {
            principal.src = this.dataset.src;
        }

        document.querySelectorAll('[data-galeria-miniatura]').forEach(function (b) {
            b.classList.remove('ativa');
        });

        this.classList.add('ativa');
    });
});
