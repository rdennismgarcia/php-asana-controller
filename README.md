# Asana Controller for PHP MVC Framework

This repository provides a controller for a custom PHP MVC framework that automates the creation of **projects, sections, and tasks in Asana** based on user input.  
It allows you to dynamically generate Asana project structures through a simple POST request endpoint or form submission.

---

## 📂 Project Structure

```
app/
├─ controllers/
│  └─ Asana.php       # Handles project creation logic and Asana API calls
├─ views/
│  └─ asana.php       # Simple HTML form interface to trigger the controller
```

---

## 🚀 Features

- Automatically creates a new Asana project with a dynamic name.
- Generates predefined sections (`SEO`, `Creative`, `Content`, `Social`).
- Populates each section with relevant tasks and helpful HTML instructions.
- Integrates links back to your domain for keyword research, topic creation, meta details, and image uploads.
- Supports both form submissions and direct API calls.

---

## 🛠️ Installation Guide

### 1. Clone the repository
Clone this project into the `app/controllers/` directory of your PHP MVC framework:

```bash
git clone https://github.com/rdennismgarcia/php-asana-controller.git
```

Or manually copy `Asana.php` into your `app/controllers/` directory and `asana.php` into `app/views/`.

---

### 2. Set required environment values

Open `app/controllers/Asana.php` and replace the placeholder values at the top of the file with your actual configuration:

```php
private $yourDomain = 'https://yourdomain.com';  // Your live domain or base URL
private $token      = 'ASANA_PERSONAL_ACCESS_TOKEN'; // Your Asana PAT
private $workspace  = 'ASANA_WORKSPACE_GID';         // Your Asana Workspace GID
```

- **yourDomain** – The base URL of your web app where dashboards and campaigns are hosted.
- **token** – Your [Asana Personal Access Token](https://developers.asana.com/docs/personal-access-token).
- **workspace** – The [Workspace GID](https://developers.asana.com/docs/workspaces) where projects should be created.

---

### 3. Deploy to your server

Upload the repository (or the `Asana.php` controller and `asana.php` view) into your PHP MVC project directory on your hosting server.  
If you're using a platform like Namecheap shared hosting:

- Upload via FTP or Git.
- Make sure the correct PHP version (7.4+) is active.
- If shell access is not enabled, request it or deploy via cPanel → File Manager.

---

## 📡 Endpoint Usage

Once installed, the controller exposes an endpoint:

```
POST https://yourdomain.com/asana
```

### 🧪 Example Request (cURL)

```bash
curl -X POST https://yourdomain.com/asana   -d "category=SEO Campaign"   -d "keyword=best marketing tools"
```

This will:

- Create a new Asana project titled:  
  `SEO Campaign - Keyword: best marketing tools`
- Generate sections and tasks automatically.
- Add task notes with helpful instructions and links back to your domain.

---

## 🧰 Form Usage (Optional UI)

A basic form is provided at `app/views/asana.php`.  
Access it in your browser (e.g., `https://yourdomain.com/asana/form`) and fill in:

- **Category** – Project category name
- **Keyword** – Main keyword or topic focus

Then click **“Add Project to Asana”** to trigger the automation.

---

## ✅ Example Workflow

1. POST request or form submission is sent to `/asana`.
2. A new project is created in your Asana workspace.
3. Predefined sections (`SEO`, `Creative`, `Content`, `Social`) are created.
4. Tasks are automatically generated under each section.
5. Task descriptions include contextual instructions and links back to your domain.

---

## 🧩 Customization

- Modify the `$sections` array in `Asana.php` to change section names or tasks.
- Adjust the HTML instructions inside the `if ($taskName === ...)` conditions to suit your workflow.
- You can add new sections or extend the payload with additional fields supported by the [Asana API](https://developers.asana.com/docs/).

---

## 📎 Notes

- Make sure your hosting server supports outbound `cURL` requests, as this is how the controller communicates with Asana.
- If you encounter a `401 Unauthorized` error, double-check your Asana token.
- Workspace GIDs and Project GIDs are available in the Asana web app URL or via the Asana API.

---

## 🧑‍💻 Author

**Dennis Garcia**  
GitHub: [@rdennismgarcia](https://github.com/rdennismgarcia)

---

## 📜 License

This project is licensed under the MIT License.
