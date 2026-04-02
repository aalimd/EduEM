# StandardTemplate

Internal authoring scaffold for new courses.

## How to use

1. Copy this folder to a new course directory name, for example `courses/AcuteCoronarySyndrome`.
2. Update `index.php`:
   - course title and subtitle
   - content slide array
   - quiz questions and explanations
   - references and completion text
3. Keep `StandardTemplate` itself inactive and hidden from student listings.
4. Register the copied folder as a real active course in the database or seed files.

## Quality bar before publishing

- Replace all placeholder text
- Add at least one real table, figure, or algorithm
- Include current references or guidelines
- Make quiz items test clinical decisions, not trivia
- Confirm navigation, completion, and slide numbering still work
