UniqueGiftNest WordPress Theme — Workflow-ready edition
======================================================

Install:
1. Upload the ZIP in Appearance > Themes > Add New > Upload Theme.
2. Activate the theme.
3. Go to Settings > Permalinks and click Save Changes once.
4. Create/select the Home page and set it as the static homepage in Settings > Reading if needed.
5. Set the primary menu under Appearance > Menus.

Automated product publishing:
- Products are NOT intended to be entered manually in WordPress.
- The operator submits only the Zazzle product URL into the project's source database/workflow.
- After the workflow's research/approval step, it sends the prepared product data to the WordPress REST API:
  POST /wp-json/wp/v2/ugn_product
- Authenticate the workflow with a dedicated WordPress Application Password over HTTPS.
- Standard post fields: title, content, excerpt, status (draft or publish), and ugn_gift_category taxonomy term IDs.
- Custom REST meta fields:
  _ugn_zazzle_url  = Zazzle self-promotion/product URL
  _ugn_image_url   = public image URL served from Cloudflare R2
  _ugn_price       = display price text (only when supplied/verified)
  _ugn_button_label = optional CTA label
- The workflow should upload/copy the approved product image to R2 first, then pass its public URL in _ugn_image_url.
- Use status=draft if the workflow requires a human approval before publication; use status=publish only after the agreed approval condition is met.
- The theme displays products received through this endpoint automatically on the homepage and products archive.
- The theme does not itself scrape Zazzle or decide whether a product should be published; that decision and data preparation belong to the workflow.

Elementor:
- Standard WordPress pages remain editable with Elementor. The automated product archive and product templates use this theme's layouts.

Notes:
- Product images, titles, descriptions, categories, Zazzle URLs and verified prices are supplied by the workflow, not entered by hand.
- Cloudflare R2 is used for product image files; WordPress stores the R2 image URL in product metadata.
- A WordPress Application Password and workflow HTTP Request configuration still need to be configured before live publishing.

Package version: 1.2.1. The stylesheet includes the required WordPress theme header.
