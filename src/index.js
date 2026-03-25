import { createRoot, render } from "@wordpress/element";
import apiFetch from "@wordpress/api-fetch";
import App from "./App";

if (window.krefrmDashAdmin?.nonce) {
  apiFetch.use(apiFetch.createNonceMiddleware(window.krefrmDashAdmin.nonce));
}

let rootInstance = null;
let mountedContainer = null;

function getHashRoute() {
  return window.location.hash.replace(/^#\/?/, "");
}

function isDashboardRoute() {
  const route = getHashRoute();
  return route === "dashboard";
}

function unmountDashboardApp() {
  if (rootInstance) {
    rootInstance.unmount();
    rootInstance = null;
  }

  if (mountedContainer && !createRoot) {
    mountedContainer.innerHTML = "";
  }

  mountedContainer = null;
}

function mountDashboardApp() {
  const container = document.getElementById("krefrm-dashboard-root");

  if (!container) {
    return false;
  }

  if (mountedContainer === container) {
    return true;
  }

  unmountDashboardApp();

  if (createRoot) {
    rootInstance = createRoot(container);
    rootInstance.render(<App />);
  } else {
    render(<App />, container);
  }

  mountedContainer = container;
  return true;
}

function mountWhenReady(maxTries = 60) {
  if (!isDashboardRoute()) {
    unmountDashboardApp();
    return;
  }

  if (mountDashboardApp()) {
    return;
  }

  if (maxTries <= 0) {
    return;
  }

  window.requestAnimationFrame(() => mountWhenReady(maxTries - 1));
}

function syncDashboardMount() {
  if (isDashboardRoute()) {
    mountWhenReady();
  } else {
    unmountDashboardApp();
  }
}

window.addEventListener("hashchange", syncDashboardMount);
window.addEventListener("load", syncDashboardMount);

if (document.body) {
  const observer = new MutationObserver(() => {
    if (isDashboardRoute() && !mountedContainer) {
      mountWhenReady();
    }
  });

  observer.observe(document.body, { childList: true, subtree: true });
}

syncDashboardMount();
