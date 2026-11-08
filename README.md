# AVClass Quiz

Independent plugin repository for quizzes and exams. The initial package defines the plugin manifest, bootstrap contract, Twig namespace and MariaDB schema for exams, questions, options, attempts and answers.

## Status
Early scaffold: schema and listing screen are included. Exam authoring, timed attempts, autosave, grading and teacher reports are not yet implemented.

## Install (planned)
Install into the AVClass plugin directory, register its Composer PSR-4 namespace, run the SQL migration once, then enable `quiz` in Core's plugin configuration.
