import { analyzeWebsite } from "./api";
import type { PreviewResponse } from "./types";

const form = document.querySelector<HTMLFormElement>("#preview-form");
const urlInput = document.querySelector<HTMLInputElement>("#url");
const resultContainer = document.querySelector<HTMLDivElement>("#result");
const statusContainer = document.querySelector<HTMLParagraphElement>("#status");

function renderResult(data: PreviewResponse): void {
  if (!resultContainer) return;

  resultContainer.innerHTML = `
    <div class="card">
      <h2>${escapeHtml(data.ogTitle || data.title || "No title found")}</h2>
      <p><strong>URL:</strong> ${escapeHtml(data.url)}</p>
      <p><strong>Title:</strong> ${escapeHtml(data.title ?? "—")}</p>
      <p><strong>Description:</strong> ${escapeHtml(data.description ?? "—")}</p>
      <p><strong>OG Title:</strong> ${escapeHtml(data.ogTitle ?? "—")}</p>
      <p><strong>OG Description:</strong> ${escapeHtml(data.ogDescription ?? "—")}</p>
      ${
        data.ogImage
          ? `<div>
               <p><strong>OG Image:</strong></p>
               <img src="${data.ogImage}" alt="Open Graph preview image" class="preview-image" />
             </div>`
          : "<p><strong>OG Image:</strong> —</p>"
      }
    </div>
  `;
}

function setStatus(message: string): void {
  if (statusContainer) {
    statusContainer.textContent = message;
  }
}

function escapeHtml(value: string): string {
  const div = document.createElement("div");
  div.textContent = value;
  return div.innerHTML;
}

form?.addEventListener("submit", async (event) => {
  event.preventDefault();

  if (!urlInput?.value) {
    setStatus("Please enter a URL.");
    return;
  }

  setStatus("Analyzing website...");
  if (resultContainer) {
    resultContainer.innerHTML = "";
  }

  try {
    const data = await analyzeWebsite(urlInput.value.trim());
    renderResult(data);
    setStatus("Done.");
  } catch (error) {
    const message =
      error instanceof Error ? error.message : "Unknown error occurred";
    setStatus(message);
  }
});