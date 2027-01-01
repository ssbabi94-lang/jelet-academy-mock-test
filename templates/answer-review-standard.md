# JELET Academy Mock Test — Answer Review Standard

Apply this standard to every new mock test and every existing mock test when updating its answer-review renderer and downloadable answer sheet.

## Answer Review (on-screen)
For every question, render in this order:
1. Question number and question text.
2. All four options (A–D).
3. Correct option: green background, green border, readable dark-green text, and a “Correct Answer” label.
4. If the student's selected option is incorrect: that selected option gets a red background, red border, readable dark-red text, and a “Your Choice” label. If selected correctly, the correct option remains green.
5. A compact summary below the options:
   - “Your Answer”: green when correct, red when incorrect, neutral grey “Not Attempted” when blank.
   - “Correct Answer”: always green.
6. Explanation.

## Downloaded answer sheet (PDF/print)
Use the same question → four options → answer summary → explanation order and the same red/green option highlighting. Ensure the downloaded document preserves background fills when printed to PDF (include print color adjustment CSS where supported).

## State handling
Treat null, undefined, and negative option indices as not attempted. Never label an unattempted question as a selected answer. Escape all question, option, subject, and explanation text before inserting it into HTML.

## Regression checklist
- Correctly attempted: correct option green; Your Answer green; Correct Answer green.
- Incorrectly attempted: chosen option red; correct option green; Your Answer red; Correct Answer green.
- Unattempted: no option marked as the student's choice; correct option green; Your Answer says “Not Attempted”; Correct Answer green.
- Confirm on-screen Answer Review and downloaded/printed answer sheet match.
- Do not change timer, marking scheme, scoring, navigation, explanations, or other exam behavior.
