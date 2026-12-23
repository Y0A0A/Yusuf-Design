# Browser checks

Start with the six seeded designs. Use three independent sessions for designer, intended client and another client. Use dummy values only.

| Function | Action | Expected outcome |
| --- | --- | --- |
| Browse | Filter by Packaging, open Dune Coffee, use as inspiration | Two results and the correct preselected design |
| Quote | Reject a bad email, then send a valid brief | One reference, a private key shown once and a Requested project |
| Quote | Enter a positive deposit and terms as designer | Client sees Quoted with the amount |
| Portfolio | Publish a seventh work and hide it | Visible once and then excluded from public list and detail |
| Authentication | Sign out and try a wrong project key | Sign-in fails. The correct key opens only that job |
| Access | Load a different client's reference or download URL | Access denied |
| Deposit | Try decline then approval | Quoted is preserved on decline and one simulation receipt appears on success |
| Kit | Save two identical colours, then two distinct colours and a typeface | First rejected, second displayed |
| Review | Request a warmer ink and resend the edited kit | Review becomes Active, then Review again |
| Approval | Approve as the client | Changes close and the designer can attach the final ZIP |
| Delivery | Try a damaged ZIP, then a trusted valid ZIP up to 1 MiB | First rejected and the second downloadable by the intended client |
| Layout | Check the public gallery and delivered project room on phone and desktop sizes | No horizontal scrolling at 320, 390, 768, 1024 and 1440 CSS pixels |
