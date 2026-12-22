import Link from "next/link";
import { TELEGRAM_CHANNEL as TELEGRAM } from "@/lib/config";
import { Crumbs, meta } from "@/lib/seo";
import s from "../inner.module.css";
import BlogList from "./BlogList";

export const metadata = meta({
  title: "Блог",
  description: "Где бизнес теряет деньги и как их вернуть. Статьи, выступления и интервью Михаила Попова.",
  path: "/blog/",
});

export default function BlogPage() {
  return (
    <main>
      <section className={`container ${s.top}`}>
        <Crumbs items={[{ t: "Блог" }]} />
        <div className={s.headRow}>
          <h1 className="h1">Блог</h1>
          <div className={s.blogHeadRight}>
            <p className="lead">Где бизнес теряет деньги и как их вернуть. Статьи, выступления и интервью.</p>
            <Link href="/media/" className="btn btn-outline">Публикации в СМИ</Link>
          </div>
        </div>
      </section>
      <BlogList />
      <section className="band-navy">
        <div className={`container ${s.subscribe}`}>
          <div>
            <h2>Новые разборы — в Telegram-канале</h2>
            <p>Кейсы, статьи и записи выступлений.</p>
          </div>
          <a href={TELEGRAM} className="btn btn-gold" target="_blank" rel="noopener">Подписаться</a>
        </div>
      </section>
    </main>
  );
}
