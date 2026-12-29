import { defineConfig } from 'vitepress'

const OWNER = 'initearth'
const REPO = 'think-ueditor'
const repoUrl = `https://github.com/${OWNER}/${REPO}`

const rawBase = process.env.VITEPRESS_BASE || `/${REPO}/`
const base = rawBase.endsWith('/') ? rawBase : `${rawBase}/`

export default defineConfig({
  base,
  lang: 'zh-CN',
  title: 'think-ueditor',
  description: 'UEditor Plus 的 ThinkPHP 8 集成包，内置前端产物、配置接口与发布命令',
  cleanUrls: true,
  lastUpdated: false,
  ignoreDeadLinks: false,
  srcExclude: ['README.md'],

  head: [
    ['link', { rel: 'icon', type: 'image/svg+xml', href: `${base}favicon.svg` }],
    ['meta', { name: 'theme-color', content: '#3451b2' }],
    ['meta', { property: 'og:type', content: 'website' }],
    ['meta', { property: 'og:title', content: 'think-ueditor' }],
    ['meta', {
      property: 'og:description',
      content: 'UEditor Plus 的 ThinkPHP 8 集成包，内置前端产物、配置接口与发布命令',
    }],
  ],

  themeConfig: {
    logo: '/favicon.svg',

    nav: [
      { text: '指南', link: '/guide/' },
      { text: 'API', link: '/api/server' },
      { text: 'GitHub', link: repoUrl },
    ],

    sidebar: [
      {
        text: '开始使用',
        items: [
          { text: '简介', link: '/guide/' },
          { text: '安装与发布', link: '/guide/installation' },
          { text: '配置接口', link: '/guide/configuration' },
          { text: '前端接入', link: '/guide/frontend' },
        ],
      },
      {
        text: '上传接口示例',
        items: [
          { text: '接入与配置', link: '/guide/example-upload' },
          { text: '鉴权与自定义上传', link: '/guide/auth' },
          { text: '安全检查', link: '/guide/security' },
          { text: '常见问题', link: '/guide/faq' },
        ],
      },
      {
        text: '示例 API 参考',
        items: [
          { text: '后端接口', link: '/api/server' },
          { text: 'PHP 类与枚举', link: '/api/classes' },
        ],
      },
    ],

    search: {
      provider: 'local',
    },

    socialLinks: [
      { icon: 'github', link: repoUrl },
    ],

    editLink: {
      pattern: `${repoUrl}/edit/main/docs/:path`,
      text: '在 GitHub 上编辑此页',
    },

    footer: {
      message: '基于 Apache-2.0 许可证发布',
      copyright: 'Copyright © initearth',
    },
  },
})
