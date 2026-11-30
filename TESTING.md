# Manual Test Plan

Record actual outcomes and dates when you execute each test. Do not mark a test passed before running it.

| # | Test | Steps | Expected result | Result |
|---|---|---|---|---|
| 1 | New visitor | Submit a new name and email | New visitor row created; upload page opens | Not run |
| 2 | Returning visitor | Re-enter same email | Existing visitor recognised; no duplicate visitor | Not run |
| 3 | Valid image | Upload a JPG under 5 MB with consent | Image stored and row inserted | Not run |
| 4 | Invalid type | Try a PDF or renamed non-image | Server rejects it | Not run |
| 5 | Oversized image | Upload image over 5 MB | Server rejects it | Not run |
| 6 | Multiple images | Upload 2–10 valid images | Each image saved and counted | Not run |
| 7 | Missing consent | Submit without consent | Upload blocked | Not run |
| 8 | Slideshow | Open display page with saved photos | Images rotate every 8 seconds | Not run |
| 9 | Live update | Keep display open and upload a new image | New image joins queue without resetting current slide | Not run |
| 10 | Previous photos | Return using the same email | Earlier images remain in slideshow | Not run |
| 11 | Two visitors | Use two browsers/sessions to upload at once | Both visitors' photos are saved separately | Not run |
| 12 | Persistence | Restart Apache/MySQL and reload | Visitor and photo records remain | Not run |
| 13 | Broken image | Remove a test image file from storage | Display skips the missing image | Not run |

## Execution record
For each test, write the date, browser, actual result, pass/fail, and any issue fixed.
