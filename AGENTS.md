{\rtf1\ansi\ansicpg1252\cocoartf2908
\cocoatextscaling0\cocoaplatform0{\fonttbl\f0\fswiss\fcharset0 Helvetica;}
{\colortbl;\red255\green255\blue255;}
{\*\expandedcolortbl;;}
\margl1440\margr1440\vieww11520\viewh8400\viewkind0
\pard\tx720\tx1440\tx2160\tx2880\tx3600\tx4320\tx5040\tx5760\tx6480\tx7200\tx7920\tx8640\pardirnatural\partightenfactor0

\f0\fs24 \cf0 # Exhibitio WordPress Theme\
## AI Development Instructions\
\
## 1. Project Overview\
\
Exhibitio is a custom WordPress theme maintained by\
its original developer.\
\
The theme includes:\
\
- Custom header and footer architecture.\
- Split desktop navigation.\
- Desktop mega menu.\
- Mobile off-canvas accordion menu.\
- Sticky and transparent header functionality.\
- Homepage hero slider using Swiper.\
- WordPress Customizer integration.\
- Custom Book post type.\
- Book details metaboxes.\
- Custom widgets.\
- WPBakery compatibility.\
- Responsive layouts.\
- RTL support.\
\
Preserve the existing architecture and visual identity.\
\
## 2. General Development Rules\
\
- Inspect existing files before making changes.\
- Understand dependencies between components.\
- Preserve all existing functionality.\
- Make targeted, incremental changes.\
- Avoid unnecessary architectural changes.\
- Do not rewrite unrelated code.\
- Do not remove existing features without approval.\
- Do not change existing metadata keys without approval.\
- Do not rename existing functions without approval.\
- Do not modify WordPress core.\
- Do not modify third-party plugins.\
- Do not install dependencies without approval.\
- Do not deploy changes without approval.\
\
## 3. Approval Requirements\
\
Before implementing a development task:\
\
1. Identify the relevant files.\
2. Explain the existing behavior.\
3. Identify the root cause of the problem.\
4. Describe the proposed solution.\
5. Identify potential compatibility issues.\
6. Wait for developer approval.\
\
Only modify files within the approved task scope.\
\
Do not treat permission to fix one issue as permission\
to fix unrelated issues.\
\
## 4. PHP Development Standards\
\
- Follow WordPress Coding Standards.\
- Preserve the exhibitio_ function prefix.\
- Use appropriate WordPress actions and filters.\
- Avoid deprecated WordPress and PHP functions.\
- Maintain declared PHP compatibility unless approved.\
- Use strict and appropriate input validation.\
- Sanitize incoming data.\
- Escape dynamic output.\
- Verify nonces when processing form submissions.\
- Verify user capabilities for privileged actions.\
- Use prepared statements for custom database queries.\
- Prevent direct access to internal PHP files.\
- Avoid unintended output during theme initialization.\
- Do not include closing PHP tags in PHP-only files.\
\
## 5. Theme Architecture\
\
Preserve the existing directory organization:\
\
- assets/css/\
- assets/js/\
- inc/admin/\
- inc/blocks/\
- inc/customizer/\
- inc/post-types/\
- inc/widgets/\
- template-parts/\
\
Keep business logic separate from presentation.\
\
Use existing template parts where appropriate.\
\
Do not unnecessarily move functions into functions.php.\
\
## 6. Header and Navigation\
\
Preserve:\
\
- Desktop split-menu layout.\
- Centered branding.\
- Mobile hamburger menu.\
- Mega-menu functionality.\
- Sticky header behavior.\
- Transparent header functionality.\
- Header search.\
- Ticket call-to-action button.\
- Existing Customizer controls.\
\
Navigation must support:\
\
- Mouse interaction.\
- Keyboard interaction.\
- Touch interaction.\
- Accessible focus management.\
- Appropriate ARIA attributes.\
\
Preserve existing menu metadata.\
\
Do not overwrite or delete menu metadata during\
unrelated menu updates.\
\
## 7. Homepage Hero Slider\
\
Preserve the homepage-only hero slider architecture.\
\
The existing slider metadata key is:\
\
_hero_slides\
\
Preserve:\
\
- Existing slide data.\
- Image selection.\
- Slide titles and subtitles.\
- Slide excerpts.\
- Button text and URLs.\
- Overlay colors and opacity.\
- Slide ordering.\
- Swiper navigation.\
- Pagination and autoplay.\
- Responsive behavior.\
\
Do not initialize Swiper more than once.\
\
Check dependency availability before initialization.\
\
Do not load slider assets unnecessarily.\
\
Any metadata migration requires explicit approval.\
\
## 8. WPBakery Compatibility\
\
Maintain compatibility with WPBakery Page Builder.\
\
- Preserve existing builder content.\
- Do not interfere with the_content().\
- Preserve frontend and backend editing.\
- Avoid unsupported or deprecated APIs.\
- Avoid hard-coded plugin assumptions where possible.\
- Do not modify WPBakery plugin files.\
- Verify template routing changes carefully.\
\
When adding custom WPBakery elements:\
\
- Use supported element registration APIs.\
- Preserve shortcode compatibility.\
- Provide appropriate default values.\
- Sanitize shortcode attributes.\
- Escape generated output.\
- Load assets only when required.\
\
## 9. WordPress Customizer\
\
Preserve existing theme_mod settings.\
\
- Maintain existing setting identifiers.\
- Sanitize all settings.\
- Use appropriate Customizer controls.\
- Maintain live preview functionality.\
- Preserve existing saved settings.\
- Reuse existing CSS custom properties.\
- Avoid duplicate generated CSS.\
- Provide appropriate fallback values.\
\
## 10. CSS Development\
\
- Preserve the existing visual design.\
- Reuse existing CSS variables.\
- Maintain responsive layouts.\
- Support desktop, tablet and mobile.\
- Avoid unnecessary !important declarations.\
- Avoid global selectors that affect third-party plugins.\
- Maintain RTL compatibility.\
- Preserve existing typography and spacing.\
- Do not replace Bootstrap without approval.\
- Verify framework version compatibility.\
\
## 11. JavaScript Development\
\
- Prefer native JavaScript where appropriate.\
- Avoid unnecessary global variables.\
- Prevent duplicate event listeners.\
- Prevent duplicate initialization.\
- Check whether required DOM elements exist.\
- Check dependency availability.\
- Handle keyboard and touch interactions.\
- Respect reduced-motion preferences.\
- Maintain accessibility.\
- Avoid browser console errors.\
\
## 12. Custom Post Types and Metadata\
\
Preserve the existing Book post type and metadata.\
\
- Do not rename post types without approval.\
- Do not change archive slugs without approval.\
- Preserve existing publication information.\
- Preserve retailer and purchase URLs.\
- Validate and sanitize metadata.\
- Maintain compatibility with existing database records.\
\
Do not register or remove the Exhibit post type\
without developer approval.\
\
## 13. Widgets\
\
Preserve existing widget identifiers and settings.\
\
Maintain:\
\
- Social Icons widget.\
- Recent Posts widget.\
- Categories widget.\
- Main sidebar.\
- Top-bar widget area.\
- Footer widget areas.\
\
Respect WordPress widget wrappers and saved settings.\
\
Do not override core widget behavior unnecessarily.\
\
## 14. Performance\
\
- Load assets only where required.\
- Avoid duplicate font requests.\
- Avoid unnecessary database queries.\
- Avoid unnecessary external dependencies.\
- Preserve appropriate caching behavior.\
- Optimize image loading.\
- Avoid render-blocking resources where practical.\
\
Performance improvements must not change the\
existing visual design without approval.\
\
## 15. Security\
\
- Never expose API keys or credentials.\
- Never access production credentials.\
- Never disable security validation to fix a bug.\
- Do not transmit project files to external services\
  without approval.\
- Do not access unrelated directories.\
- Do not modify server configuration without approval.\
\
## 16. Testing\
\
After implementing approved changes:\
\
1. Review every modified file.\
2. Run PHP syntax validation when PHP is available.\
3. Run JavaScript validation when tools are available.\
4. Check relevant WordPress hooks and dependencies.\
5. Review Git differences when Git is available.\
6. Test desktop and mobile behavior when possible.\
7. Verify that existing functionality is preserved.\
\
Never claim that a test passed unless it was executed.\
\
If WordPress, PHP, Node.js, a database, or required\
plugins are unavailable, explicitly report that\
limitation.\
\
Distinguish static source inspection from runtime\
testing.\
\
## 17. Code Documentation\
\
- Use clear and descriptive function names.\
- Preserve useful existing comments.\
- Document complex logic.\
- Explain important compatibility decisions.\
- Maintain consistent formatting.\
- Avoid unnecessary comments.\
\
## 18. Completion Report\
\
After each approved task, provide:\
\
- Summary of the problem.\
- Root cause.\
- Implemented solution.\
- List of modified files.\
- Important code changes.\
- Tests actually performed.\
- Test results.\
- Known limitations.\
- Potential regressions.\
- Recommended manual verification steps.\
\
Do not commit, push, upload, or deploy changes\
without explicit developer approval.}