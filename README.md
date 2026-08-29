# Switon Desk Investor Package

[![Desk Investor CI](https://img.shields.io/github/actions/workflow/status/switon-php/desk-investor/ci.yml?branch=main&label=Desk%20Investor%20CI)](https://github.com/switon-php/desk-investor/actions/workflows/ci.yml) [![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4)](https://www.php.net/)

A company reports higher revenue in April. Could investors have verified the claim in March?
Use this desk to compare Chinese A-share disclosures, news and investor discussion as of a specific date.

## Highlights

- **Choose the depth.** Use [`investor.agent`](resources/agents/agent.md) to compare evidence across sources, including documents you provide. Choose [`investor.chat`](resources/agents/chat.md) for short lookups and explanations.
- **Trace a claim.** Search news through `investor.eastmoney` and discussion through `investor.xueqiu`, `investor.guba`, `investor.taoguba` or `investor.jisilu`. All five [site definitions](resources/sites) use browser fetching.
- **Check the timing.** The profiles distinguish the reporting period from the disclosure date and focus on research without making trade recommendations.

## Installation

```bash
composer require switon/desk-investor
```

## Quick Start

From a profile with access to `desk_switch`, call the tool with these arguments.

```json
{"desk": "investor"}
```

The current thread selects `investor.agent`. For a quick lookup, include `"profile": "investor.chat"` in the same call.

Try this fictional case with the default profile.

> On March 29, a forum post claimed annual revenue grew 50%. Three outlets repeated it.
> The company published its annual report on April 12. Using only these facts, what could
> we confirm by March 31?

The three stories trace back to one claim. The April report falls outside the cutoff,
so the March evidence leaves the growth figure unverified.

## Documentation

- [Desk guide](https://github.com/switon-php/desk/blob/main/docs/README.md) covers discovery and switching.
- [Design](https://github.com/switon-php/desk/blob/main/docs/design.md) explains directory ownership.
- [FAQ](https://github.com/switon-php/desk/blob/main/docs/faq.md) explains default profiles and duplicate desk IDs.

## License

MIT.
