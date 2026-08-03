export const INITIAL_PROJECTS = [
  {
    id: "okotunes",
    title: "okotunes",
    subtitle: "Ultra-Fast Personal Music Streamer & Storage Engine",
    category: "Audio & Media",
    description: "Containerized personal web-based music streaming service designed for high-performance audio delivery backed by Cloudflare R2 zero-egress storage and SQLite metadata engine.",
    techStack: ["PHP", "SQLite", "Cloudflare R2", "Docker", "Render"],
    githubUrl: "https://github.com/theteqmaster-cyber/okotunes",
    youtubeVideoId: "dQw4w9WgXcQ",
    youtubeUrl: "https://www.youtube.com/watch?v=dQw4w9WgXcQ",
    duration: "14:45",
    views: 2480,
    featured: true,
    chapters: [
      { time: "00:00", title: "Introduction & Zero-Egress Architecture" },
      { time: "02:15", title: "Cloudflare R2 & Presigned URL Generation" },
      { time: "05:40", title: "SQLite Full-Text Audio Search & Caching" },
      { time: "09:20", title: "Docker Containerization & Render Deployment" },
      { time: "13:10", title: "Performance Benchmarks & Final Demo" }
    ],
    takeaways: [
      "Zero egress fees using Cloudflare R2 object storage signed links.",
      "Ultra-fast SQL querying for track indexing and instant playlist loading.",
      "Dockerized microservice architecture ready for instant deployment on Render."
    ]
  },
  {
    id: "glopkit",
    title: "glopkit",
    subtitle: "Cyber-Glass AI UI Bible & Design System Engine",
    category: "AI & Tools",
    description: "Zero-dependency, high-aesthetic UI reference library, design system token engine, AI rulebook/lexicon, and interactive visual sandbox for modern web apps.",
    techStack: ["CSS Tokens", "Vanilla JS", "Vite", "Glassmorphism", "Design System"],
    githubUrl: "https://github.com/theteqmaster-cyber/glopkit",
    youtubeVideoId: "L_LUpnjgPso",
    youtubeUrl: "https://www.youtube.com/watch?v=L_LUpnjgPso",
    duration: "12:10",
    views: 4890,
    featured: true,
    chapters: [
      { time: "00:00", title: "The Anti-Default Aesthetic Baseline" },
      { time: "02:30", title: "HSL Color Palette & Token Binding" },
      { time: "05:15", title: "Glassmorphism & Lighting Layering Rules" },
      { time: "08:40", title: "AI Prompt-to-UI Translation Lexicon" },
      { time: "10:55", title: "Building Components with Glopkit Tokens" }
    ],
    takeaways: [
      "Translates high-level human UI prompts into strict CSS HSL specs.",
      "Eliminates unstyled raw elements and harsh default browser styles.",
      "Provides glassmorphism backdrops with GPU-accelerated blur filters."
    ]
  },
  {
    id: "mspot",
    title: "MSpot",
    subtitle: "Homelab Local Music Streamer & Spatial Audio Engine",
    category: "Audio & Media",
    description: "Lightweight, self-hosted web music streaming platform designed to run on personal local homelabs with Web Audio API DSP, binaural 3D spatial positioning, and dynamic range control.",
    techStack: ["Web Audio API", "JavaScript", "HTML5", "Homelab", "Spatial Audio"],
    githubUrl: "https://github.com/theteqmaster-cyber/mspot",
    youtubeVideoId: "fJ9rUzIMcZQ",
    youtubeUrl: "https://www.youtube.com/watch?v=fJ9rUzIMcZQ",
    duration: "16:05",
    views: 1980,
    featured: false,
    chapters: [
      { time: "00:00", title: "Local Media Indexing & Homelab Setup" },
      { time: "03:20", title: "Web Audio API Spatialization Graph" },
      { time: "07:10", title: "Binaural 3D Headphone Panning Mechanics" },
      { time: "11:45", title: "Dynamic Range Compression & Equalizer" },
      { time: "14:30", title: "Mobile Touch Interface & Offline Caching" }
    ],
    takeaways: [
      "Custom DSP audio processing pipeline directly inside the browser.",
      "Simulated 3D acoustic room reverbs without native binary plugins.",
      "Optimized zero-latency streaming over private local WiFi networks."
    ]
  },
  {
    id: "mbkstudio",
    title: "MBK Studio",
    subtitle: "Automated AI Video Storytelling & Production Suite",
    category: "AI & Tools",
    description: "Free automated storytelling video engine converting text scripts into full narration, generated imagery, automated subtitles, and upload-ready short videos.",
    techStack: ["Python", "FFmpeg", "Text-to-Speech", "Stable Diffusion", "Node.js"],
    githubUrl: "https://github.com/theteqmaster-cyber/mbkstudio",
    youtubeVideoId: "Ke90Tje7VS0",
    youtubeUrl: "https://www.youtube.com/watch?v=Ke90Tje7VS0",
    duration: "21:15",
    views: 5410,
    featured: true,
    chapters: [
      { time: "00:00", title: "Automated Story Production Pipeline" },
      { time: "04:15", title: "Script Parsing & Speech Synthesis" },
      { time: "08:50", title: "Keyframe Prompt Generation & Image API" },
      { time: "13:30", title: "FFmpeg Audio/Video Sync & Subtitle Rendering" },
      { time: "18:20", title: "Batch Exporting & YouTube Shorts Pipeline" }
    ],
    takeaways: [
      "End-to-end automation from raw story script to finalized MP4 video.",
      "Programmatic FFmpeg subtitle burning with animated keyword highlights.",
      "Eliminates subscription costs for visual content creation."
    ]
  },
  {
    id: "cportal",
    title: "cportal",
    subtitle: "Secondary School & Student Management Portal",
    category: "FinTech & EdTech",
    description: "Lightweight, elegant management portal for secondary schools featuring fee tracking, student report card generation, teacher grading workflows, and administrative analytics.",
    techStack: ["PHP", "MySQL", "Bootstrap / Glass UI", "PDF Generator"],
    githubUrl: "https://github.com/theteqmaster-cyber/cportal",
    youtubeVideoId: "7wtfhZwyrcc",
    youtubeUrl: "https://www.youtube.com/watch?v=7wtfhZwyrcc",
    duration: "13:40",
    views: 2190,
    featured: false,
    chapters: [
      { time: "00:00", title: "School Portal Requirements & Roles" },
      { time: "02:50", title: "Student Record Management & Fee Ledger" },
      { time: "06:15", title: "Teacher Markbook & Automated Report Cards" },
      { time: "10:00", title: "PDF Export Engine & Parent Portal View" }
    ],
    takeaways: [
      "Role-based authorization for Headmasters, Teachers, and Parents.",
      "Automated grade calculation and customized PDF report generation.",
      "Optimized for low-spec web servers in developing school districts."
    ]
  },
  {
    id: "yallo",
    title: "Yallo",
    subtitle: "Kid-Safe Interactive AI Learning Companion",
    category: "AI & Tools",
    description: "Kid-safe, lightweight voice-enabled AI learning companion designed for low-cost mobile devices and web browsers, helping young learners ask questions and explore STEM topics safely.",
    techStack: ["JavaScript", "Web Speech API", "LLM Wrapper", "HTML5 Canvas"],
    githubUrl: "https://github.com/theteqmaster-cyber/yallo",
    youtubeVideoId: "kJQP7kiw5Fk",
    youtubeUrl: "https://www.youtube.com/watch?v=kJQP7kiw5Fk",
    duration: "11:55",
    views: 3740,
    featured: false,
    chapters: [
      { time: "00:00", title: "Designing Kid-Safe AI Boundaries" },
      { time: "02:40", title: "Browser Voice Recognition & Synthesis" },
      { time: "05:30", title: "STEM Q&A Prompt Filtering & Guardrails" },
      { time: "09:15", title: "Interactive Visual Avatars & Reward Badges" }
    ],
    takeaways: [
      "Strict content filtering prevents unsafe or inappropriate AI outputs.",
      "Voice-first interface enables hands-free learning for young children.",
      "Runs smoothly on low-spec budget devices with zero heavy dependencies."
    ]
  },
  {
    id: "notak3",
    title: "notak3",
    subtitle: "AI Writing Companion & Knowledge Base Workspace",
    category: "AI & Tools",
    description: "Context-aware AI writing assistant and Markdown knowledge workspace offering smart autosuggestions, research summarization, and graph document linking.",
    techStack: ["React", "Markdown / KaTeX", "Vector Embeddings", "Vite"],
    githubUrl: "https://github.com/theteqmaster-cyber/notak3",
    youtubeVideoId: "YQHsXMglC9A",
    youtubeUrl: "https://www.youtube.com/watch?v=YQHsXMglC9A",
    duration: "17:10",
    views: 4210,
    featured: false,
    chapters: [
      { time: "00:00", title: "Markdown Workspace & Bi-Directional Links" },
      { time: "03:45", title: "Real-Time AI Autocompletion & Context Window" },
      { time: "08:10", title: "Document Embedding Search & RAG Vector Graph" },
      { time: "13:00", title: "Distraction-Free Focus Mode & Export Formats" }
    ],
    takeaways: [
      "Bi-directional wiki links create an interconnected knowledge web.",
      "Inline AI suggestion inline overlay seamlessly assists long-form writing.",
      "Local-first document storage ensures total privacy and instant load times."
    ]
  }
];
