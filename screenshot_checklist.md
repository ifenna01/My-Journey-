# Screenshot checklist (Windows)

Press **Windows + Shift + S**, drag over the area, and the picture goes to the clipboard.
Paste it into Word straight away (Ctrl + V) and add the caption. Crop out the taskbar and anything personal.
Take the shots in this order so the data on screen makes sense.

| No. | When to take it | What to show | Figure caption | Goes in |
| --- | --- | --- | --- | --- |
| 1 | After step 1 of the README | XAMPP Control Panel with Apache and MySQL green | Figure 4.1: XAMPP Control Panel | 4.3 System Implementation |
| 2 | After importing schema.sql | phpMyAdmin, database yoruba_translator, left list showing the three tables | Figure 4.2: Database tables in phpMyAdmin | 4.3 |
| 3 | Same place | Structure tab of the translations table | Figure 4.3: Structure of the translations table | 4.3 |
| 4 | Same place | Browse tab of the rules table (15 rows) | Figure 4.4: The rules table | 4.3 |
| 5 | Before signing in | Sign-in page | Figure 4.5: Sign-in screen | 4.6 User Interface |
| 6 | Sign in wrongly once | Sign-in page with the error message | Figure 4.6: Wrong password message | 4.5 System Testing |
| 7 | Signed in as student1 | Translate page, empty | Figure 4.7: Translate screen | 4.6 |
| 8 | Translate 74 as Number | Result with rules used and working | Figure 4.8: Result for the number 74 | 4.7 Output Screens |
| 9 | Translate 25 as Money (type 25) | Result for the naira amount | Figure 4.9: Result for a naira amount | 4.7 |
| 10 | Type 1,000 and press Translate | Range error message | Figure 4.10: Out-of-range input rejected | 4.5 |
| 11 | Type 1.5 and press Translate | Decimal error message | Figure 4.11: Decimal input rejected | 4.5 |
| 12 | Type abc and press Translate | Digits-only message | Figure 4.12: Non-numeric input rejected | 4.5 |
| 13 | After a few translations | History page as student1 (own records only) | Figure 4.13: Student history | 4.6 |
| 14 | Click Print on one row | Printable sheet | Figure 4.14: Printable sheet | 4.7 |
| 15 | Click Rules | Read-only rules list | Figure 4.15: Rules screen | 4.6 |
| 16 | Sign in as lecturer1 | History page with the User and Type filters | Figure 4.16: Lecturer history with filters | 4.6 |
| 17 | Same account | Usage report | Figure 4.17: Usage report | 4.7 |
| 18 | Sign in as admin | Manage users page | Figure 4.18: Manage users | 4.6 |
| 19 | Sign in as student1, then type report.php in the address bar | Access denied message | Figure 4.19: Student blocked from a lecturer page | 4.5 |
| 20 | Command Prompt, run the test file | Full test output with the summary lines | Figure 4.20: Test runner output | 4.5 |

Take shot 20 last, after you have run `C:\xampp\php\php.exe tests\run_tests.php`.
