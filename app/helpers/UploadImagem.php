<?php

class UploadImagem
{
    private string $pasta;
    private string $caminhoPublico = 'assets/img/produtos/';

    public function __construct()
    {
        $this->pasta = __DIR__ . '/../../public/assets/img/produtos/';
    }

    public function salvar(array $arquivos): array
    {
        if (empty($arquivos['name']) || !is_array($arquivos['name'])) {
            return [];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);

        $permitidos = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        $validos = [];

        foreach ($arquivos['name'] as $indice => $nomeOriginal) {

            $erro = $arquivos['error'][$indice] ?? UPLOAD_ERR_NO_FILE;

            if ($erro === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            if ($erro !== UPLOAD_ERR_OK) {
                throw new RuntimeException('Erro ao enviar uma imagem.');
            }

            $temporario = $arquivos['tmp_name'][$indice];

            if (!is_uploaded_file($temporario)) {
                throw new RuntimeException('Arquivo de imagem inválido.');
            }

            $tamanho = filesize($temporario);

            if ($tamanho === false || $tamanho > 5 * 1024 * 1024) {
                throw new RuntimeException('Cada imagem deve ter no máximo 5 MB.');
            }

            $mime = $finfo->file($temporario);

            if (!isset($permitidos[$mime])) {
                throw new RuntimeException('Formato de imagem não permitido.');
            }

            if (getimagesize($temporario) === false) {
                throw new RuntimeException('O arquivo enviado não é uma imagem válida.');
            }

            $validos[] = [
                'temporario' => $temporario,
                'extensao' => $permitidos[$mime]
            ];
        }

        if (count($validos) > 5) {
            throw new RuntimeException('Você pode enviar no máximo 5 imagens.');
        }

        if (!is_dir($this->pasta)) {
            throw new RuntimeException('A pasta de imagens não foi encontrada.');
        }

        $salvos = [];

        try {
            foreach ($validos as $imagem) {

                $nomeArquivo = bin2hex(random_bytes(16))
                    . '.' . $imagem['extensao'];

                $destino = $this->pasta . $nomeArquivo;

                if (!move_uploaded_file($imagem['temporario'], $destino)) {
                    throw new RuntimeException('Não foi possível salvar uma imagem.');
                }

                $salvos[] = $this->caminhoPublico . $nomeArquivo;
            }

            return $salvos;

        } catch (Throwable $erro) {

            $this->excluir($salvos);

            throw $erro;
        }
    }

    public function excluir(array $caminhos): void
    {
        foreach ($caminhos as $caminho) {

            $nomeArquivo = basename($caminho);
            $arquivo = $this->pasta . $nomeArquivo;

            if (is_file($arquivo)) {
                unlink($arquivo);
            }
        }
    }
}
