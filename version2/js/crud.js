// Valida si hay archivos para subir y así cambiar de json a formData
function getFormDataSmart(formElement) {
    const hasFile = [...formElement.elements].some(el => el.type === 'file' && el.files.length > 0);

    if (hasFile) {
        return new FormData(formElement); // Para archivos
    } else {
        const formData = new FormData(formElement);
        const json = {};
        for (const [key, value] of formData.entries()) {
            json[key] = value;
        }
        return json;
    }
}

// ✅ Función genérica para cualquier método y tipo de datos
async function fetchApi(url, method = 'GET', data = null, headers = {}) {
    method = method.toUpperCase();

    const isFormData = data instanceof FormData;

    const options = {
        method,
        headers: {
            ...(isFormData ? {} : { 'Content-Type': 'application/json' }),
            ...headers
        }
    };

    if (data && method !== 'GET') {
        options.body = isFormData ? data : JSON.stringify(data);
    }

    if (data && method === 'GET' && !isFormData) {
        const params = new URLSearchParams(data).toString();
        url += `?${params}`;
    }

    try {
        const response = await fetch(url, options);
        if (!response.ok) {
            throw new Error(`Error ${response.status}: ${response.statusText}`);
        }
        const contentType = response.headers.get("content-type");
        return contentType && contentType.includes("application/json")
            ? await response.json()
            : await response.text();
    } catch (error) {
        console.error('Fetch error:', error);
        return null;
    }
}

// Ejemplo de uso
// ✅ Uso con formulario
// document.getElementById('miFormulario').addEventListener('submit', function (e) {
//     e.preventDefault();
//     const formData = getFormDataSmart(this);
//     fetchApi('/api/registro', 'POST', formData)
//         .then(res => console.log('Respuesta:', res));
// });