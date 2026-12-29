Citizen Report - MVC folder arrangement

Folder structure follows the teacher sample:
- controllers/ : controller entry files for each page
- models/      : database connection
- views/       : original page files and presentation assets
- index.php    : project entry point

The original page contents and UI/business logic have been retained. Only the database include path
and stylesheet path were adjusted so the moved files can locate the model and CSS.

Important: the source project is procedural PHP, so its SQL and request-processing logic are still
inside the original page files now located in views/. This is a folder-level MVC arrangement that
matches the teacher's three-folder layout; it is not a full Model-View-Controller refactor like
moving every SQL operation into model classes. A full MVC refactor necessarily changes code structure.
