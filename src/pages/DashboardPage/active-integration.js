import { __ } from "@wordpress/i18n";

export const INTEGRATION_DEFINITIONS = [
  {
    id: "email-notification",
    name: __("Email Notification", "kreebi-forms"),
    description: __(
      "Send an email notification to one or more recipients every time a form is submitted.",
      "kreebi-forms",
    ),
  },
  {
    id: "json-view",
    name: __("JSON View", "kreebi-forms"),
    description: __(
      "Add a JSON View tab inside the advanced form editor for raw schema inspect and edits.",
      "kreebi-forms",
    ),
  },
  {
    id: "webhook",
    name: __("Webhook & Zapier", "kreebi-forms"),
    description: __(
      "Send form data to external services via webhooks or integrate with Zapier.",
      "kreebi-forms",
    ),
  },
  {
    id: "captcha",
    name: __("Captcha Protection", "kreebi-forms"),
    description: __(
      "Add Google reCAPTCHA v3 to protect every form submission from spam and bots.",
      "kreebi-forms",
    ),
  },
  {
    id: "google-sheet",
    name: __("Google Sheets", "kreebi-forms"),
    description: __(
      "Auto-save form submissions to a Google Sheet for analysis and teamwork.",
      "kreebi-forms",
    ),
  },
  {
    id: "payment",
    name: __("Payment Processing", "kreebi-forms"),
    description: __(
      "Accept payments using Stripe or PayPal in your forms.",
      "kreebi-forms",
    ),
  },
];

export default function ActiveIntegration({
  loading,
  featuredIntegrations,
  navigate,
}) {
  return (
    <section className="krefrm-dashboard-integrations">
      <div className="krefrm-dashboard-integrations__head">
        <h3>{__("Active Integrations", "kreebi-forms")}</h3>

        {featuredIntegrations.length > 0 && (
          <button
            type="button"
            className="krefrm-dashboard-section-link"
            onClick={() => navigate("integrations")}
          >
            {__("View More Integrations Options", "kreebi-forms")}
          </button>
        )}
      </div>

      <div
        className="krefrm-dashboard-integrations__grid"
        aria-label="Integrations"
      >
        {loading ? (
          <div className="krefrm-dashboard-loading">
            {__("Loading...", "kreebi-forms")}
          </div>
        ) : featuredIntegrations.length === 0 ? (
          <div className="krefrm-dashboard-no-integrations">
            <p>
              {__(
                "No active integrations yet. Enable one from the Integrations page to start configuring.",
                "kreebi-forms",
              )}
            </p>
          </div>
        ) : (
          featuredIntegrations.map((integration) => (
            <article key={integration.id} className="krefrm-integration-card">
              <div className="krefrm-integration-card__top">
                <div className="krefrm-integration-card__icon">🔌</div>
                <div>
                  <h4>{integration.name}</h4>
                  <p className="krefrm-integration-card__subtitle">
                    {integration.description}
                  </p>
                </div>
              </div>
              <button
                type="button"
                className="krefrm-integration-card__button"
                onClick={() => navigate(`integrations/${integration.id}`)}
              >
                {__("Configure", "kreebi-forms")}
              </button>
            </article>
          ))
        )}
      </div>
    </section>
  );
}
