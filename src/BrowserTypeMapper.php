<?php

/**
 * This file is part of the mimmi20/ua-data-mapper package.
 *
 * Copyright (c) 2015-2026, Thomas Mueller <mimmi20@live.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace UaDataMapper;

use UaBrowserType\Type as BrowserType;

use function mb_strtolower;

/**
 * class with caching and update capabilities
 */
final class BrowserTypeMapper
{
    /**
     * maps the browser type
     *
     * @throws void
     *
     * @api
     */
    public function mapBrowserType(string | null $browserType): BrowserType
    {
        if ($browserType === null) {
            return BrowserType::Unknown;
        }

        return match (mb_strtolower($browserType)) {
            'browser', 'mobile browser' => BrowserType::Browser,
            'transcoder' => BrowserType::Transcoder,
            'bot', 'robot', 'bot/crawler' => BrowserType::Bot,
            'bot-trancoder' => BrowserType::BotTrancoder,
            'library' => BrowserType::Library,
            'offlinebrowser', 'offline browser', 'read-it-later service' => BrowserType::OfflineBrowser,
            'useragentanonymizer', 'useragent anonymizer' => BrowserType::UseragentAnonymizer,
            'wapbrowser', 'wap browser', 'wap-browser' => BrowserType::WapBrowser,
            'application' => BrowserType::Application,
            'mobile app', 'mobile-application' => BrowserType::MobileApplication,
            'pim' => BrowserType::Pim,
            'email-client', 'emailclient', 'email client' => BrowserType::EmailClient,
            'multimediaplayer', 'mediaplayer', 'multimedia player', 'multimedia-player' => BrowserType::MultimediaPlayer,
            'feedreader', 'feed reader', 'feed fetcher', 'feed parser', 'feed-reader' => BrowserType::FeedReader,
            'tool', 'search tools', 'benchmark' => BrowserType::Tool,
            'search bot' => BrowserType::SearchBot,
            'ai search crawler', 'ai-search' => BrowserType::AiSearchCrawler,
            'social media agent' => BrowserType::SocialMediaAgent,
            'site monitor' => BrowserType::SiteMonitor,
            'bot-syndication-reader', 'ai data scraper', 'seo-analytics' => BrowserType::Crawler,
            'ai assistant', 'ai-assistant' => BrowserType::AiAssistant,
            'service agent', 'service bot' => BrowserType::ServiceAgent,
            'ai agent', 'ai-crawler' => BrowserType::AiAgent,
            'security checker', 'security search bot', 'security-search-bot' => BrowserType::SecurityChecker,
            'unknown' => BrowserType::Unknown,
            default => BrowserType::fromName(mb_strtolower($browserType)),
        };
    }
}
