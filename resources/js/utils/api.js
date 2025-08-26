export async function ensureCsrf() {
  await fetch('/sanctum/csrf-cookie', {
    credentials: 'include',
  });
}
export async function fetchJson(url, options = {}) {
  const res = await fetch(url, {
    credentials: 'include',
    headers: {
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      ...(options.headers || {}),
    },
    ...options,
  });

  // Bei nicht erfolgreichem Status: Fehlermeldung herausarbeiten
  if (!res.ok) {
    let message = `HTTP ${res.status}`;
    try {
      // Versuche JSON-Fehler herauszulesen
      const errJson = await res.clone().json();
      if (errJson?.error) message = errJson.error;
      else if (errJson?.message) message = errJson.message;
    } catch {
      try {
        // Oder Text-Body
        const txt = await res.clone().text();
        if (txt) message = txt;
      } catch {}
    }
    const error = new Error(message);
    error.status = res.status;
    throw error;
  }

  // Wenn kein Content (204), gib null zurück
  if (res.status === 204) return null;

  // Versuche JSON zu parsen
  try {
    return await res.json();
  } catch {
    return null;
  }
}
