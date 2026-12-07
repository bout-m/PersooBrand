# PersooBrand — Personal Branding Agency Website

Multi-page agency website built for **PersooBrand** (initiation internship project at **ESTE**), showcasing video production, scriptwriting, and marketing strategy services with interactive 3D hero visuals, scroll animations, and a PHP/MySQL contact form.

🌐 **Live Demo:** [https://bout-m.github.io/PersooBrand/](https://bout-m.github.io/PersooBrand/)  
*(Note: `index.html`, `about.html`, and `services.html` are hosted live on GitHub Pages; the `contact.php` form requires a local/PHP server with MySQL.)*

## ✨ Features

- **3D Interactive Hero (`Spline`):** Embedded 3D Spline scene on the landing page.
- **Smooth Animations:** Powered by **GSAP** and **AOS** (Animate On Scroll), including an interactive FAQ accordion and scroll-to-top button (`app.js`).
- **Multi-Page Structure:** Dedicated **Home** (`index.html`), **About** (`about.html`), **Services** (`services.html`), and **Contact** (`contact.php`) pages.
- **PHP & MySQL Contact Form (`contact.php`):** Saves client inquiries into the `messages.message_site` MySQL table.
- **Responsive Navigation:** Mobile hamburger menu and custom styling in `style.css`.

## 🛠️ Tech Stack

- **Frontend:** `HTML5`, `CSS3`, `JavaScript`, `GSAP`, `AOS`, `Spline 3D Viewer`, `Font Awesome`
- **Backend (Contact Form):** `PHP`, `MySQL` (`mysqli`)

## 📁 Project Structure

```text
PersooBrand/
├── index.html      # Landing page with Spline 3D hero & services overview
├── about.html      # Agency story and team overview
├── services.html   # Detailed agency services
├── contact.php     # Contact form & MySQL submission handler
├── style.css       # Custom stylesheet
├── app.js          # Mobile navigation, scroll-to-top, and GSAP FAQ accordion
├── img/            # Agency assets, service icons, and client/team visuals
└── README.md
```

## 🚀 Local Setup (with Contact Form)

1. Place the folder in your PHP server root (e.g., `C:\xampp\htdocs\PersooBrand`).
2. Start **Apache** and **MySQL** in XAMPP.
3. Create a MySQL database named `messages` with a `message_site` table (`name`, `email`, `phone`, `message`).
4. Open `http://localhost/PersooBrand/index.html`.
