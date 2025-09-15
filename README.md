# Yoast REST Meta Support

A lightweight WordPress plugin that enables **read/write access** to Yoast SEO fields (focus keyphrase and meta description) via the WordPress REST API.

This is useful if you generate content externally (e.g. with Python, Node.js, etc.) and want to automatically populate Yoast SEO fields when creating posts.

---

## 🚀 Features

- Exposes Yoast SEO **focus keyphrase** (`_yoast_wpseo_focuskw`) in the REST API
- Exposes Yoast SEO **meta description** (`_yoast_wpseo_metadesc`) in the REST API
- Supports both **GET** and **POST/PUT** requests

---

## 📦 Installation

1. Clone or download this repository.
2. Upload the folder to your WordPress site under `wp-content/plugins/yoast-rest-meta`
3. Activate the plugin in **WordPress Admin → Plugins**.

---

## 🔌 Usage

### Create a post with Yoast data

Make a request to the WordPress REST API endpoint `/wp-json/wp/v2/posts`.

#### Example JSON request:

```json
{
	"title": "Example Post",
	"content": "This is the content body",
	"status": "draft",
	"meta": {
		"_yoast_wpseo_focuskw": "children books",
		"_yoast_wpseo_metadesc": "A short SEO-friendly description of the post."
	}
}
```

---

## 🐍 Python Example

```bash
import requests, base64

WP_URL = "https://yourdomain.com/wp-json/wp/v2"
WP_USER = "your-username"
WP_APP_PASSWORD = "your-app-password"

auth_header = base64.b64encode(f"{WP_USER}:{WP_APP_PASSWORD}".encode()).decode()
headers = {
    "Authorization": f"Basic {auth_header}",
    "Content-Type": "application/json"
}

post_data = {
    "title": "My SEO Post",
    "content": "Post body content...",
    "status": "draft",
    "meta": {
        "_yoast_wpseo_focuskw": "kinderboeken",
        "_yoast_wpseo_metadesc": "Een korte beschrijving voor SEO, niet langer dan 155 tekens."
    }
}

r = requests.post(f"{WP_URL}/posts", headers=headers, json=post_data)
print(r.json())

```

---

## ✅ Verification

After creating a post, go to the WordPress editor:

- Scroll down to the **Yoast SEO** box
- You should see the **Focus keyphrase** and **Meta description** fields auto-filled 🎉

---

##📖 License

This plugin is licensed under the GPLv2 or later. See LICENSE for details here: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
