#!/usr/bin/env python3
import asyncio
import json
import sys
import traceback
from datetime import datetime, timezone
from typing import List, Dict, Any, Optional

from playwright.async_api import async_playwright, Page

MAX_RETRIES = 3
HEADLESS = True
DEBUG = False
SITES_TO_SCRAPE = ["vacancymail"]


def log_error(context: str, exc: Exception) -> None:
    traceback.print_exc(file=sys.stderr)
    sys.stderr.write(f"\n[ERROR] {context}: {exc}\n")


def normalize_text(text: Optional[str]) -> str:
    if not text:
        return ""
    return " ".join(text.split()).strip()


def make_job(title: str, url: str) -> dict:
    return {
        "title": normalize_text(title),
        "company": "VacancyMail",
        "location": "",
        "is_remote": None,
        "employment_type": "",
        "date_posted": "",
        "description": "",
        "duties": "",
        "qualifications": "",
        "how_to_apply": "",
        "url": url,
        "source": "VacancyMail",
        "date_scraped": datetime.now(timezone.utc).isoformat(),
    }


async def with_retries(coro_func, *args, context: str = "", **kwargs):
    last_exc = None
    for attempt in range(1, MAX_RETRIES + 1):
        try:
            return await coro_func(*args, **kwargs)
        except Exception as exc:
            last_exc = exc
            log_error(f"{context} (attempt {attempt}/{MAX_RETRIES})", exc)
            if attempt == MAX_RETRIES:
                raise
    raise last_exc


async def scrape_vacancymail(page: Page) -> List[dict]:
    url = "https://vacancymail.co.zw/jobs"
    jobs: List[dict] = []

    await with_retries(
        page.goto,
        url,
        wait_until="domcontentloaded",
        timeout=60000,
        context="vacancymail.goto",
    )

    anchors = await page.query_selector_all("a")
    seen_links = set()

    for a in anchors:
        try:
            href = await a.get_attribute("href")
            if not href:
                continue
            if href.startswith("#") or href.startswith("mailto:") or href.startswith("tel:"):
                continue
            if "/jobs/" not in href:
                continue
            if not href.startswith("http"):
                href = f"https://vacancymail.co.zw{href}"
            if href in seen_links:
                continue
            seen_links.add(href)

            title = normalize_text(await a.text_content() or "")
            if not title:
                continue
            if href.rstrip("/") == "https://vacancymail.co.zw/jobs":
                continue

            jobs.append(make_job(title, href))
        except Exception as exc:
            log_error("vacancymail.anchor", exc)

    return jobs


async def main():
    all_jobs: List[dict] = []
    try:
        async with async_playwright() as p:
            browser = await p.chromium.launch(headless=HEADLESS)
            context = await browser.new_context()
            page = await context.new_page()

            all_jobs.extend(await scrape_vacancymail(page))

            await browser.close()
    except Exception as exc:
        log_error("main", exc)

    print(json.dumps(all_jobs, ensure_ascii=False))


if __name__ == "__main__":
    asyncio.run(main())
    