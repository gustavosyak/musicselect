MP3 VAULT — INSTALAÇÃO E USO
========================================

O QUE O SITE FAZ
- Permite enviar um ou vários arquivos MP3 pelo próprio painel.
- Lista automaticamente os arquivos MP3 que estiverem na pasta /upload.
- Também reconhece músicas colocadas nessa pasta por FTP ou pelo Gerenciador de Arquivos da hospedagem.
- Pesquisa pelo nome do arquivo.
- Gera o endereço público direto do arquivo, terminando em .mp3.
- Permite copiar o link e reproduzir a música no player do site.
- Funciona sem Node.js; utiliza PHP e HTML/CSS/JavaScript.

REQUISITOS
- Hospedagem com PHP 7.4 ou superior.
- Extensão Fileinfo do PHP (recomendada para validar os áudios).
- Espaço em disco e permissão de gravação na pasta /upload.
- Para arquivos grandes, a hospedagem precisa permitir o tamanho desejado no PHP.

INSTALAÇÃO
1. Extraia o conteúdo do ZIP.
2. Envie TODOS os arquivos e pastas para a pasta pública do site (geralmente public_html ou www).
3. Confira se a pasta "upload" foi enviada junto com o restante.
4. Dê permissão de escrita à pasta /upload, normalmente 755 ou 775. Use 755 primeiro; se a hospedagem negar gravação, consulte o suporte antes de alterar permissões.
5. Acesse o domínio pelo navegador.
6. Envie uma música pelo painel para testar.

ENVIAR MÚSICAS POR FTP / GERENCIADOR DE ARQUIVOS
- Abra a pasta /upload dentro do site.
- Envie os arquivos .mp3 para essa pasta.
- Atualize a página: as músicas aparecem automaticamente na biblioteca.
- Não é necessário editar banco de dados nem cadastrar cada música.

COMO USAR O LINK
1. Pesquise o nome da música na biblioteca.
2. Clique em "Copiar link".
3. O endereço copiado será um link direto semelhante a:
   https://seudominio.com/upload/nome-da-musica.mp3
4. Esse endereço pode ser aberto no navegador ou informado a um player compatível com MP3, como o sistema de áudio do MTA:SA.

PROTEGER A ÁREA DE ENVIO (RECOMENDADO)
Por padrão, o envio pelo painel fica público. Para exigir uma chave:
1. Abra o arquivo config.php.
2. Localize a linha:
   define('UPLOAD_PASSWORD', '');
3. Coloque uma senha forte entre as aspas simples, por exemplo:
   define('UPLOAD_PASSWORD', 'SUA-SENHA-FORTE-AQUI');
4. Salve o arquivo e envie novamente para a hospedagem.
A partir daí, o painel solicitará a chave antes de aceitar envios. O envio por FTP continua disponível.

LIMITE DE ARQUIVOS
- O limite interno inicial é de 100 MB por arquivo (MAX_UPLOAD_MB em config.php).
- A hospedagem também controla upload_max_filesize e post_max_size.
- Se aparecer erro de tamanho, ajuste esses parâmetros no painel da hospedagem ou solicite ao suporte. Exemplo de configuração PHP:
    upload_max_filesize = 100M
    post_max_size = 120M
    max_execution_time = 180
    max_input_time = 180
- Alguns provedores não permitem alterar esses valores pelo usuário.

OBSERVAÇÕES
- O site lista apenas arquivos com extensão .mp3.
- Os nomes são preservados, com pequenos ajustes para evitar caracteres que possam quebrar o endereço.
- Se já existir uma música com o mesmo nome, o sistema acrescenta (2), (3) etc., sem sobrescrever o arquivo anterior.
- Para o link público funcionar, a pasta upload precisa estar dentro da pasta pública do domínio.
- A hospedagem precisa servir arquivos .mp3 com suporte a áudio (MIME audio/mpeg). Isso é padrão na maioria dos servidores web.
- Se o domínio usar HTTPS, os links são gerados automaticamente com HTTPS.
