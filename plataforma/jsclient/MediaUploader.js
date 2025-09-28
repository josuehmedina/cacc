function MediaUploader(options) {
  var noop = function () {};
  this.file = options.file;
  this.token = options.token;
  this.metadata = options.metadata;
  this.baseUrl = options.baseUrl;
  this.params = options.params || {};
  this.onComplete = options.onComplete || noop;
  this.onError = options.onError || noop;
  this.onProgress = options.onProgress || noop;

  this.upload = function () {
    var xhr = new XMLHttpRequest();
    var url = this.baseUrl + '?uploadType=resumable&' + new URLSearchParams(this.params).toString();
    xhr.open('POST', url, true);
    xhr.setRequestHeader('Authorization', 'Bearer ' + this.token);
    xhr.setRequestHeader('Content-Type', 'application/json; charset=UTF-8');
    xhr.setRequestHeader('X-Upload-Content-Type', this.file.type);

    xhr.onload = () => {
      var uploadUrl = xhr.getResponseHeader('Location');
      this.sendFile(uploadUrl);
    };

    xhr.onerror = this.onError;
    xhr.send(JSON.stringify(this.metadata));
  };

  this.sendFile = function (uploadUrl) {
    var xhr = new XMLHttpRequest();
    xhr.open('PUT', uploadUrl, true);
    xhr.setRequestHeader('Content-Type', this.file.type);

    // ✅ Soporte para progreso
    xhr.upload.addEventListener('progress', (event) => {
      if (this.onProgress && typeof this.onProgress === 'function') {
        this.onProgress(event);
      }
    });

    xhr.onload = () => {
      if (xhr.status === 200 || xhr.status === 201) {
        this.onComplete(xhr.response);
      } else {
        this.onError(xhr.response);
      }
    };

    xhr.onerror = this.onError;
    xhr.send(this.file);
  };
}