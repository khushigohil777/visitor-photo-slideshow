# Assumptions and Design Decisions

1. **Visitor identity:** Email address is used as the unique visitor key because the assignment requires returning visitor recognition but does not specify an identity method. Email is not verified in this starter build, so it is a convenience identifier rather than proof of identity.
2. **Visitor name:** A returning visitor may update the display name associated with their email.
3. **Photo duration:** Each photo is displayed for 8 seconds. The assignment asks for a specific duration but does not define one.
4. **File formats:** JPG/JPEG, PNG, and WEBP are accepted as common web image formats.
5. **File limits:** Each image is limited to 5 MB and each upload submission to 10 images to limit storage and request size.
6. **Consent:** A required checkbox records consent at upload time. The consent statement tells the visitor that approved images may be displayed publicly and that they must have permission from people shown.
7. **Display policy:** In this starter version, consented uploads are marked `approved` and shown in the public slideshow. A real event should add organiser moderation before public display.
8. **Returning visitors' photos:** The slideshow query retrieves all approved, consented photos, so earlier photos from returning visitors are included automatically.
9. **Concurrent uploads:** Each request has its own visitor session and uploaded filenames are random. MySQL stores separate photo rows, avoiding filename collisions and cross-visitor overwrites.
10. **Live updates:** The display polls the photo API every 3 seconds. Newly discovered photos are appended to the queue; the current photo is not reset.
11. **Storage:** Images are stored on the web server in `uploads/photos/`; database rows store the generated filename and visitor relationship.
12. **Deletion:** This starter version documents a contact-the-organiser removal process. A production-ready self-service deletion or moderation page is not included yet.
13. **Display order:** Photos are shown oldest first, and the queue loops continuously in the browser.
14. **Deployment:** The local setup assumes Apache and MySQL, such as XAMPP. Separate devices can access the display only after the application is hosted on a network-accessible server.
