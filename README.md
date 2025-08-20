

# 🎵 MoodBeat

MoodBeat is a **web-based music creation platform** built with **Laravel**, **SQLite**, and the **Web Audio API**. It transforms your browser into a complete music studio where users can compose, mix, record, and export songs without needing external software.

---

## 🚀 Features

* **Mood-based Music Selection**

  * Choose from pre-made instrumental tracks (guitar, drums, bass, etc.) based on mood.

* **Custom Track Creation**

  * Play a **virtual piano or guitar** directly in the browser.
  * Keyboard bindings (e.g., E5, B2) mapped to notes using event listeners.
  * Record and download tracks, or save them to your profile.

* **Mixer Studio**

  * Combine multiple tracks (mood + custom).
  * Apply effects: **Reverb, Chorus, EQ, Pitch Control, Volume, Looping**.
  * Real-time mixing powered by the **Web Audio API**.

* **Vocals Integration**

  * Record vocals directly in the browser.
  * Apply voice effects and blend with background music.
  * Export a complete song (music + vocals).

* **User Accounts**

  * Authentication & login system.
  * Save tracks, mixes, and full songs to your account.

---

## 🛠️ Tech Stack

* **Framework:** Laravel
* **Frontend:** Blade, JavaScript (Web Audio API, Tone.js, WaveSurfer.js)
* **Database:** SQLite
* **Authentication:** Laravel Breeze (with email/password)

---

## ⚡ Installation

Clone the repository:

```bash
git clone https://github.com/Laiqa-Islam/moodbeat.git
cd moodbeat
```

Install dependencies:

```bash
composer install
npm install && npm run dev
```

Set up environment:

```bash
cp .env.example .env
php artisan key:generate
```

Run migrations:

```bash
php artisan migrate
```

Start the server:

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

---

## 🎹 Usage

1. Log in or register.
2. Select a **mood track** or create your own via the **virtual instruments**.
3. Record and save your track.
4. Open the **Mixer Studio** to layer tracks, apply effects, and adjust settings.
5. Add your vocals and fine-tune the sound.
6. Export your complete song 🎶

---

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!
Feel free to fork this repo and submit a pull request.

---

## 📄 License

This project is licensed under the **MIT License**.

![Laravel](https://img.shields.io/badge/Laravel-10.x-red)  
![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)  
![Database](https://img.shields.io/badge/Database-SQLite-blue)  

