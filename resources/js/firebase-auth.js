import { initializeApp } from "firebase/app";
import { getAuth, signInWithEmailAndPassword, sendPasswordResetEmail } from "firebase/auth";

const firebaseConfig = {
  apiKey: import.meta.env.VITE_FIREBASE_API_KEY,
  authDomain: import.meta.env.VITE_FIREBASE_AUTH_DOMAIN,
  projectId: import.meta.env.VITE_FIREBASE_PROJECT_ID,
  appId: import.meta.env.VITE_FIREBASE_APP_ID,
  storageBucket: import.meta.env.VITE_FIREBASE_STORAGE_BUCKET,
  messagingSenderId: import.meta.env.VITE_FIREBASE_MESSAGING_SENDER_ID,
};

function must(v, name) {
  if (!v) throw new Error(`Missing Firebase client env var: ${name}`);
}

must(firebaseConfig.apiKey, "VITE_FIREBASE_API_KEY");
must(firebaseConfig.authDomain, "VITE_FIREBASE_AUTH_DOMAIN");
must(firebaseConfig.projectId, "VITE_FIREBASE_PROJECT_ID");
must(firebaseConfig.appId, "VITE_FIREBASE_APP_ID");

const app = initializeApp(firebaseConfig);
const auth = getAuth(app);

async function postIdToken(idToken) {
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  const res = await fetch("/auth/firebase-login", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": csrf,
      "Accept": "application/json",
    },
    credentials: "same-origin",
    body: JSON.stringify({ idToken }),
  });

  const data = await res.json().catch(() => ({}));
  if (!res.ok) {
    throw new Error(data.message || "Login failed");
  }
  return data;
}

function setMsg(el, msg) {
  el.textContent = msg || "";
  el.classList.toggle("hidden", !msg);
}

window.FirebaseLogin = {
  async login(email, password) {
    const cred = await signInWithEmailAndPassword(auth, email, password);
    const idToken = await cred.user.getIdToken(true);
    return await postIdToken(idToken);
  },

  async forgotPassword(email) {
    return await sendPasswordResetEmail(auth, email);
  },
};


