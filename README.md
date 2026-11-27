# Knovera - AI Learning Assistant

## About
Knovera is an AI learning assistant that helps students understand any topic through clear, structured explanations from AI. Students can keep their conversations, save useful answers as personal study notes, and come back to them anytime.

## Demo
**Watch the demo video:** [Click here to watch](https://github.com/user-attachments/assets/df259032-13a9-4eb4-8de6-e76a533b1764)

## Screenshots
### Chat Page
![Chat](screenshots/Chat.png)
### Chat-thread Page
![Chat Conversation](screenshots/chat-thread.png)
### Saved Notes Page
![Saved Notes](screenshots/Notes.png)
### Quizzes Page
![quizzes](screenshots/Quizzes.png)

## Features
- Sign up, log in and log out with session-based authentication
- Ask any question and get a structured AI explanation
- Edit a question or regenerate an answer
- Conversations and messages saved in MySQL, with a recent-chats sidebar
- Save answers as notes, then browse and open them later
- Each user can only access their own chats and notes
- See Quizzes on Quiz page, open a quiz from quiz page.

## Tech Stack
**Frontend:** HTML5 and JavaScript

**Styling:** CSS3 

**Backend:** PHP 8.2 and MySQL

**AI model:** Google Gemini API

**Server:** XAMPP

## Security
1. **Password Hashing:** Passwords are stored with `password_hash()`
2. **SQL Injection Protection:** All queries use prepared statements.
3. **CSRF Protection:** CSRF tokens on forms and requests.
4. **Session Security:** HTTP-only session cookies.
5. **Access Control:** Ownership checks on every conversation and note.
6. **XSS Prevention:** All output is escaped.
7. **API Key Protection:** The key is kept in a private config file that is excluded from Git.

## How to Run
1. Install [XAMPP](https://www.apachefriends.org) and start Apache and MySQL.

3. Copy this project folder into `C:\xampp\htdocs\`.

3.In phpMyAdmin, create a database named `knovera`.

4. Copy the example config files (`config.example.php`, `api-config.example.php`) to `config.php` and `api-config.php`.

6. Add your database details and your Google Gemini API key to them.

8. Visit `http://localhost/Ai-assistant/` in your browser.
   
## THANK YOU
Thank you for viewing my project! Feel free to reach out if you have any questions or feedback.
