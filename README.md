# 🗃️ PHP CRUD System: Student Records Manager

A tiny **Create, Read, Update, Delete** app in plain PHP. 🎓 It keeps a list of students (first name, last name, age and major) and saves them to a **JSON file**, so you need no database and no setup beyond PHP itself.

It is a learning project: four short PHP files that show the full CRUD cycle from form to storage and back. ⚡

<p align="left">
  <img src="https://img.shields.io/badge/PHP-8%2B-777BB4.svg?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8+">
  <img src="https://img.shields.io/badge/Storage-JSON%20file-F7DF1C.svg?style=for-the-badge&logo=json&logoColor=black" alt="JSON file storage">
  <img src="https://img.shields.io/badge/Database-none-lightgrey.svg?style=for-the-badge" alt="No database">
  <img src="https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge" alt="MIT License">
</p>

## 📚 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How to Use](#-how-to-use)
- [🚀 Getting Started](#-getting-started)
- [💾 Data Format](#-data-format)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 📋 **Student list:** a table with number, first name, last name, age, major and actions.
- ➕ **Add a student** with a short form; every field is required.
- ✏️ **Edit a student:** the form opens pre-filled, with the current major selected.
- 🗑️ **Delete a student** with one button (sent as a POST request).
- 🎓 **Three majors:** Information Technology (`IT`), Software Engineering (`SE`) and Artificial Intelligence (`AI`).
- ⚠️ **Validation:** every field is required, names are trimmed (max 50 characters), the age must be a whole number from 1 to 120 and the major must be one of the three. All errors show at once above the form, and what you typed stays in the fields.
- ✅ **Success messages** after adding or updating a student.
- 🛡️ **Safe output:** every value is HTML-escaped, so a name like `<script>` is shown as text, not run.
- 🔒 **Safe writes:** the file is written with an exclusive lock, and a damaged `student.json` never crashes the list.
- 🆔 **Unique IDs** for every record, generated with `uniqid()`.
- 💾 **JSON file storage** in `student.json`: no database, no extensions, no Composer.

## 📸 Screenshots

### 📋 Students

| Student list | List after adding a student |
| :---: | :---: |
| ![Student list](./screenshots/01-students-list.webp) | ![List after adding a student](./screenshots/05-list-after-add.webp) |

### ➕ Adding a student

| Empty form | Validation error | Saved |
| :---: | :---: | :---: |
| ![Add form](./screenshots/02-add-form.webp) | ![Validation error](./screenshots/03-add-validation-error.webp) | ![Student saved](./screenshots/04-add-success.webp) |

### ✏️ Editing a student

| Pre-filled edit form | Updated | Unknown student ID (404) |
| :---: | :---: | :---: |
| ![Edit form](./screenshots/06-edit-form.webp) | ![Student updated](./screenshots/08-edit-success.webp) | ![Student not found](./screenshots/07-edit-not-found.webp) |

### 📱 Mobile (390 px)

| Student list | Add form | Validation errors | Updated |
| :---: | :---: | :---: | :---: |
| <img src="./screenshots/01-students-list-mobile.webp" alt="Mobile student list" width="200"> | <img src="./screenshots/02-add-form-mobile.webp" alt="Mobile add form" width="200"> | <img src="./screenshots/03-add-validation-error-mobile.webp" alt="Mobile validation errors" width="200"> | <img src="./screenshots/08-edit-success-mobile.webp" alt="Mobile student updated" width="200"> |

## 🧭 How to Use

1. 🏠 Open the home page to see every student.
2. ➕ Click **Add Student**, fill in the first name, last name and age, pick a major and press **Add**.
3. ✏️ Press **Edit** in a row to change that student, then save the form.
4. 🗑️ Press **Delete** in a row to remove that student.

## 🚀 Getting Started

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/php-crud-system.git
cd php-crud-system
```

### 2️⃣ Run it

Start PHP's built-in web server in the project folder:

```bash
php -S localhost:8000
# then open http://localhost:8000/
```

Apache or Nginx with PHP work too: copy the folder into the web root.

> 📝 PHP must be able to **write** `student.json` (and the folder, if the file does not exist yet). On a Linux server, give the web server user write access to it.

## 💾 Data Format

All records live in `student.json` as one JSON array:

```json
[
  { "id": "6a2a432b2bf8f", "first_name": "Iqbolshoh", "last_name": "Ilhomjonov", "age": "21", "major": "SE" }
]
```

| Field | Meaning |
| --- | --- |
| `id` | unique ID from `uniqid()` |
| `first_name`, `last_name` | the student's name |
| `age` | the student's age (1–120) |
| `major` | `IT`, `SE` or `AI` |

🧹 To start with an empty list, replace the file's content with `[]`.

## 🗂 Structure

```
php-crud-system/
├── functions.php  # Shared helpers: load/save JSON, validation, HTML escaping, page layout
├── index.php      # Read: the student table with Edit and Delete buttons
├── add.php        # Create: the add form, validation and saving
├── edit.php       # Update: the pre-filled edit form and saving
├── delete.php     # Delete: removes a student by ID (POST only)
├── student.json   # The data file with sample students
├── screenshots/   # Pictures used in this README
├── LICENSE
└── README.md
```

## 🛠 Tech Stack

- 🐘 **PHP 8+:** plain PHP with no framework and no Composer packages.
- 💾 **JSON:** `json_encode()` / `json_decode()` over one file instead of a database.
- 🧱 **HTML:** simple server-rendered forms and a table.

## 🤝 Contributing

Contributions are welcome! 💡 A few ideas:

- 🔍 search and sorting on the student list;
- 🎨 a clean responsive stylesheet;
- 🗄️ an optional MySQL (PDO) storage backend next to the JSON file.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit, push and open a pull request.

## 📄 License

[MIT](LICENSE) © 2026 Iqbolshoh Ilhomjonov.

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
