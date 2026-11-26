ORDINATION EXAM — /ordinationexam
=================================

WHAT THIS IS
The ordination exam practice app as a folder for the church website. It runs on the
existing InMotion (cPanel) hosting: plain HTML plus one PHP file for grading. No Node.js,
database or build step.

UPLOAD (cPanel > File Manager)
  1. Open public_html for the church site (the folder that holds the site's index.html).
  2. Upload ordinationexam-site.zip there and choose Extract.
  3. Visit https://<church domain>/ordinationexam/
  You should see the section list. Submit a section to check that grading works.

WHAT'S IN THE FOLDER
  index.html            the app (questions only, no answers)
  api/grade.php         grades a submitted section on the server
  private/              answer key, grader and settings; blocked from the web by .htaccess
  .htaccess             no search indexing, no folder listings

OPTIONAL: AI SECOND LOOK
  Edit private/config.php and paste an Anthropic API key. Answers the keyword grader
  would mark wrong are then re-checked by Claude, so a correct answer in other words
  is not failed. Without a key, grading uses keyword and scripture matching only.

REQUIREMENTS
  PHP 8.0 or newer (cPanel > MultiPHP Manager). The curl extension is needed only for
  the AI second look.

CHECKS AFTER UPLOAD
  https://<domain>/ordinationexam/private/exam-data.php  -> must show 403 Forbidden or a blank page
  https://<domain>/ordinationexam/api/grade.php          -> {"error":"Use POST"}
