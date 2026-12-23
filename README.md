# VentureXRCM Website: Hosting Package

A static website (HTML, CSS, JavaScript) plus one PHP form handler. It runs on standard cPanel / Apache hosting with PHP 7.4 or newer. No database and no Node.js are needed.

## What is in this package
| File | Purpose |
|---|---|
| index.html | The website (all sections, calculator, insights, contact) |
| styles.css, script.js | Styling and interactions |
| assets/ | Logo files (transparent PNG) |
| send-form.php | Server-side form handler: validation, spam protection, email to your team |
| privacy.html, terms.html | Draft legal pages (need legal review) |
| 404.html | Custom "page not found" |
| robots.txt, sitemap.xml | Search engine files |
| .htaccess | HTTPS redirect, security headers, caching, 404 page |

## Deploy on cPanel
1. Log in to cPanel and open **File Manager**.
2. Open `public_html` (or the folder of your domain). Upload `venturexrcm-website.zip` and use **Extract** so that `index.html` sits directly in that folder. Make sure the hidden file `.htaccess` is included (File Manager > Settings > Show Hidden Files).
3. Create two mailboxes in **Email Accounts**: `info@yourdomain` (receives enquiries) and `no-reply@yourdomain` (sender). If your domain is not venturexrcm.com, edit the two addresses at the top of `send-form.php`.
4. In **SSL/TLS Status**, run **AutoSSL** for the domain. The HTTPS redirect in `.htaccess` only works once SSL is active.
5. In **Email Deliverability**, make sure SPF and DKIM show as valid, so enquiry emails are not marked as spam.
6. Open the live site and submit the contact form. Confirm the email arrives at info@. The site only shows a success message when the server confirms the send.

## Connect your domain
- **Domain bought elsewhere:** either change its nameservers to the ones your host gave you, or create an A record for `@` (and for `www`) pointing to your hosting server's IP address (shown in cPanel). DNS can take up to 24 to 48 hours.
- **Domain registered with the host:** add it in cPanel under **Domains** and point the document root to the folder holding `index.html`.
- Replace `https://venturexrcm.com` in `index.html` (canonical, og tags, JSON-LD), `sitemap.xml` and `robots.txt` if your domain is different. Choose either www or non-www and redirect the other.

## After launch
- **Google Search Console:** add the property, verify it (DNS TXT record, or paste the meta tag at the marked comment in `index.html`), then submit `https://yourdomain/sitemap.xml`.
- **Google Analytics:** uncomment the marked block in the `<head>` of `index.html` and replace `G-XXXXXXXXXX`. If you add analytics, update `privacy.html` and consider a cookie notice.
- **Backups:** turn on regular cPanel backups and keep this zip.
- **Run locally:** unzip, then `php -S localhost:8000` in the folder (or open `index.html` directly; forms need PHP).

## Items you must supply or confirm before launch
- Company phone number (currently "to be confirmed") and LinkedIn page URL.
- Leadership details: full name, title, short bio and photo for Dinesh Tamilvanan (Founder & CEO), Ganeshbabu Durairaj (CFO) and Mohanraj (CDTO). Other leadership roles are placeholders.
- Approval of the draft mission and vision wording.
- Which specialties and software platforms VentureXRCM has verified experience with. Nothing is claimed beyond general support.
- Any certifications, client results, testimonials and case studies. None are invented; the site shows operating principles until you have approved material.
- Legal review of `privacy.html` and `terms.html`.
- A Business Associate Agreement process, if you will handle PHI for clients. Do not claim HIPAA certification.
- Review the two dated Industry Updates against the CMS sources before relying on them, and refresh them periodically.

## Known limits
- This is a single-page site. Article pages open inside the page (links like `#article-3`), so they are not separate pages for search engines. The 23-page structure and a Next.js build are the next stage and depend on whether your host supports Node.js.
- The form handler was not run on a live server. The front end was tested with a simulated server reply only. Email delivery depends on your host's mail setup.
- The interactive Google Map loads from Google; the address and Get Directions links always work.
