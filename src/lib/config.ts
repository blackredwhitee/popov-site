/** Глобальные настройки сайта. Значения с TODO подтверждает заказчик. */
/** Адрес сайта. Для боевой выкладки на хостинг reg.ru — https://mbpopov.ru (задаётся в сборке). */
export const SITE_URL = process.env.NEXT_PUBLIC_SITE_URL || "https://blackredwhitee.github.io/popov-site";
export const SITE_NAME = "Михаил Попов";
export const TELEGRAM = "https://t.me/popovmb";
/** Telegram-канал Михаила (для кнопок «Telegram-канал» и «Подписаться»). */
export const TELEGRAM_CHANNEL = "https://t.me/forbesnapishet";
export const TELEGRAM_HANDLE = "@popovmb";
export const FORBES = "https://www.forbes.ru/profile/361969";
/** Резюме для скачивания (public/). Пусто — PDF ещё не утверждён (в черновике заглушки). */
export const RESUME_PDF = "";

/** Яндекс Метрика. Пустой ID — счётчик не подключается. TODO: ID счётчика. */
export const METRIKA_ID = "";

export const LEAD_ENDPOINT = process.env.NEXT_PUBLIC_TELEGRAM_READY === "1" ? "/lead.php" : "";

/** Пометки-черновики на страницах. В продакшне выключить: NEXT_PUBLIC_HIDE_NOTES=1. */
export const SHOW_NOTES = process.env.NODE_ENV === "development" && process.env.NEXT_PUBLIC_HIDE_NOTES === "0";

export const BASE_PATH = process.env.NEXT_PUBLIC_BASE_PATH || "";
/** Путь к файлу из public/ с учётом basePath (для <img>, CSS url, скачивания). */
export const asset = (p: string) => `${BASE_PATH}${p}`;

/** Черновой текст — содержит [квадратные скобки]. */
export const isDraft = (t: string) => t.includes("[");
/** Показывать элемент: черновики видны только в режиме пометок. */
export const shown = (t: string) => SHOW_NOTES || !isDraft(t);
