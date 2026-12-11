# MultiSiteTopPages

Displays the top 5 most viewed pages per site as compact cards in Matomo.

## Overview

When managing multiple websites in Matomo, checking top-performing pages one site at a time or squeezing everything into a wide matrix table can get cumbersome. `MultiSiteTopPages` adds a dedicated top-level view that lists each accessible site's top 5 pages by pageviews in a clean card layout.

## Features

- Dedicated top menu page for viewing multi-site top pages at a glance
- Compact card layout per site showing the top 5 pages and pageview counts
- Truncation for long page titles/URLs to keep layouts tidy across many sites
- Respects Matomo user permissions so users only see sites they can access

## Requirements

- Matomo 5.x or 6.x (`>=5.0.0-b1,<7.0.0-b1`)
- PHP 8.x

## Installation

1. Place or clone the `MultiSiteTopPages` directory into your Matomo `plugins/MultiSiteTopPages` folder.
2. Enable **MultiSiteTopPages** in **Administration > Plugins**.

## Community & Maintainers

- **Author:** Takeshi Ueda (`@uedatakeshi`)
- **Company:** DATA TREK, Inc. / Binnacle Inc.
- **Community:** [Japan Matomo User Group](https://matomo.jp/)

## License

GPL v3+

## 日本語概要

複数サイトごとのページ別PVランキング（TOP5）をカード形式で一覧表示するMatomoプラグインです。
日本Matomoユーザー会（Japan Matomo User Group）による国内でのMatomo普及活動の一環として公開しています。
