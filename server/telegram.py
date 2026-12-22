"""Verify the private destination before enabling the form. Never log API URLs."""
import json, os, re, sys, urllib.request, urllib.parse
from pathlib import Path

token = os.environ['BOT_TOKEN'].strip()
if not re.fullmatch(r'[0-9]+:[A-Za-z0-9_-]{30,}', token):
    sys.exit('Invalid token format')

def api(method, **params):
    try:
        req = urllib.request.Request('https://api.telegram.org/bot'+token+'/'+method, urllib.parse.urlencode(params).encode())
        with urllib.request.urlopen(req,timeout=12) as res:
            return json.load(res)['result']
    except Exception:
        sys.exit('Telegram rejected '+method)

bot = api('getMe')
channel = os.getenv('CHANNEL_ID','').strip()
if not channel:
    ids = set()
    for update in api('getUpdates'):
        event = update.get('my_chat_member') or update.get('channel_post') or {}
        chat = event.get('chat',{})
        if chat.get('type')=='channel' and chat.get('title')=='Михаил Попов | Заявки с сайта':
            ids.add(str(chat['id']))
    if len(ids)!=1:
        sys.exit('No unique channel with the expected name. Set TELEGRAM_CHAT_ID.')
    channel = ids.pop()
chat = api('getChat',chat_id=channel)
if not re.fullmatch('-100[0-9]+',channel) or chat['type']!='channel' or chat.get('username') or chat.get('active_usernames'):
    sys.exit('Expected a private channel')
member = api('getChatMember',chat_id=channel,user_id=bot['id'])
if not member.get('can_post_messages'):
    sys.exit('Missing channel post permission')
print('Private channel verified. Bot can publish.')
if '--deploy' in sys.argv:
    os.umask(0o077)
    Path('channel-id').write_text(channel)
    Path('telegram.json').write_text(json.dumps(dict(token=token,channel=channel)))
