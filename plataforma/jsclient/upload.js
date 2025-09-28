
const CLIENT_ID = '722458760836-jtkr9fhi665u6o3fhhk6uqe015439uau.apps.googleusercontent.com';
const SCOPES = 'https://www.googleapis.com/auth/youtube.upload';
let tokenClient;
let accessToken;

// document.getElementById('loginBtn').addEventListener('click', () => {
//   tokenClient = google.accounts.oauth2.initTokenClient({
//     client_id: CLIENT_ID,
//     scope: SCOPES,
//     callback: (tokenResponse) => {
//       accessToken = tokenResponse.access_token;
//       document.getElementById("formularioSubirClase").classList.remove("d-none");
//       $("#loginBtn").hide();
//       gapi.load("client", initGapiClient);
//     }
//   });
//   tokenClient.requestAccessToken();
// });

function initGapiClient() {
  gapi.client.setToken({ access_token: accessToken });
  gapi.client.load('https://www.googleapis.com/discovery/v1/apis/youtube/v3/rest');
}

async function uploadVideo() {
  loadershow();
  const file = document.getElementById("videoFile").files[0];
  const title = document.getElementById("title").value;
  const description = document.getElementById("description").value;
  const privacy = document.getElementById("privacy").value; 

  const metadata = {
    snippet: {
      title: title,
      description: description
    },
    status: {
      privacyStatus: privacy 
    }
  };

  const uploader = new MediaUploader({
    baseUrl: 'https://www.googleapis.com/upload/youtube/v3/videos',
    file: file,
    token: accessToken,
    metadata: metadata,
    params: {
      part: 'snippet,status'
    },
    onProgress: function(event) {
      if (event.lengthComputable) {
        const percent = Math.round((event.loaded / event.total) * 100);
        document.getElementById("progressBar").style.width = percent + "%";
        document.getElementById("progressText").innerText = percent + "%";
      }
    },
    onError: function(data) {
      loaderhide();
      const errorResponse = JSON.parse(data);
      Swal.fire('Error', errorResponse.error.message, 'error');
    },
    onComplete: function(data) {
      loaderhide();
      const video = JSON.parse(data);
      Swal.fire('Éxito', 'El video se subió correctamente.', 'success');
      document.getElementById("url").value = video.id;
      document.getElementById("output").innerHTML =
        `<a href="https://www.youtube.com/watch?v=${video.id}" target="_blank" class="btn btn-primary">
          <i class="fas fa-eye"></i>
        </a>`;
    }
  });

  uploader.upload();
}
