import type { PreviewResponse } from "./types";

const API_URL = "http://localhost:8000";

export async function analyzeWebsite(url: string): Promise<PreviewResponse> {
  const response = await fetch(API_URL, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({ url }),
  });

  const data = await response.json();

  if (!response.ok) {
    throw new Error(data.message || "Request failed");
  }

  return data;
}