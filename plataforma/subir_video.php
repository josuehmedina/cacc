
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Subir Video a YouTube</title>
  <script src="https://accounts.google.com/gsi/client" async defer></script>
  <script src="https://apis.google.com/js/api.js"></script>
</head>
<body>
  <h2>Subir video a YouTube</h2>

  <button id="loginBtn">Iniciar sesión con Google</button>

  <form id="uploadForm" style="display:none;" onsubmit="uploadVideo(); return false;">
    <input type="text" id="title" placeholder="Título del video" required><br>
    <input type="text" id="description" placeholder="Descripción"><br> 
    <input type="file" id="videoFile" accept="video/*" required><br>
    <label for="privacy">Privacidad:</label>
    <select id="privacy" required>
    <option value="public">Público</option>
    <option value="unlisted">No listado</option>
    <option value="private" selected>Privado</option>
    </select><br>
    <button type="submit">Subir Video</button>
  </form>

  <div id="output"></div>

  <script src="jsclient/MediaUploader.js"></script>
  <script src="jsclient/upload.js"></script>
</body>
</html>
