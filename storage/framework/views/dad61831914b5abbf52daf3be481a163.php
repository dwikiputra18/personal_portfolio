<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($data['personal_information']['name']); ?> | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); }
        .gradient-text { background: linear-gradient(90deg, #60a5fa, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body class="bg-slate-950 text-slate-200 font-sans">

    <nav class="fixed w-full z-50 glass border-b border-white/10 px-6 py-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <span class="font-bold text-xl tracking-tighter">DP<span class="text-blue-500">.</span></span>
            <div class="hidden md:flex gap-8 text-sm font-medium uppercase tracking-widest">
                <a href="#about" class="hover:text-blue-400 transition">Tentang</a>
                <a href="#experience" class="hover:text-blue-400 transition">Pengalaman</a>
                <a href="#projects" class="hover:text-blue-400 transition">Proyek</a>
                <a href="#skills" class="hover:text-blue-400 transition">Skill</a>
            </div>
        </div>
    </nav>

    <section id="about" class="pt-32 pb-20 px-6">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-blue-500 font-mono mb-4 block tracking-widest">HALO, SAYA</span>
                <h1 class="text-5xl md:text-7xl font-extrabold text-white leading-tight">
                    <?php echo e($data['personal_information']['name']); ?>

                </h1>
                <p class="mt-6 text-slate-400 text-lg leading-relaxed">
                    <?php echo e($data['personal_information']['summary']); ?>

                </p>
                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $data['personal_information']['contact']['phone'])); ?>?text=Halo Dwiki, saya tertarik untuk bekerja sama dengan Anda." 
   target="_blank" 
   class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-full font-bold transition-all shadow-lg shadow-green-500/20">
    Hire Me<i class="fa-brands fa-whatsapp ml-2 text-lg"></i>
</a>
                    <div class="flex items-center gap-4 px-6 py-4 rounded-full border border-white/10">
                        <i class="fa-solid fa-location-dot text-blue-500"></i>
                        <span class="text-sm"><?php echo e($data['personal_information']['address']); ?></span>
                    </div>
                </div>
            </div>
            <div class="relative flex justify-center">
                <div class="w-64 h-64 md:w-80 md:h-80 bg-blue-600 rounded-full blur-[100px] opacity-20 absolute mt-10"></div>
                <div class="glass border border-white/10 p-8 rounded-3xl relative z-10 w-full">
                    <h3 class="text-xl font-bold mb-6 italic text-white">"Building logic, crafting experiences."</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 p-4 rounded-xl bg-white/5">
                            <i class="fa-brands fa-laravel text-3xl text-red-500"></i>
                            <div>
                                <p class="text-xs text-slate-500 uppercase">Spesialisasi</p>
                                <p class="font-bold">Laravel Developer</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-4 rounded-xl bg-white/5">
                            <i class="fa-solid fa-microchip text-3xl text-emerald-500"></i>
                            <div>
                                <p class="text-xs text-slate-500 uppercase">Minat</p>
                                <p class="font-bold">IoT Implementation</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="experience" class="py-20 bg-slate-900/50">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-16 text-center underline decoration-blue-500 decoration-4 underline-offset-8">Pengalaman Kerja</h2>
            <div class="space-y-12">
                <?php $__currentLoopData = $data['experience']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="relative pl-8 border-l border-blue-500/30">
                    <div class="absolute -left-2 top-0 w-4 h-4 bg-blue-500 rounded-full shadow-[0_0_15px_rgba(59,130,246,0.5)]"></div>
                    <div class="mb-2 flex flex-wrap justify-between items-center gap-2">
                        <h3 class="text-xl font-bold text-white"><?php echo e($exp['role']); ?></h3>
                        <span class="text-xs font-mono bg-blue-500/10 text-blue-400 px-3 py-1 rounded-full border border-blue-500/20"><?php echo e($exp['period']); ?></span>
                    </div>
                    <ul class="space-y-3 mt-4 text-slate-400">
                        <?php $__currentLoopData = $exp['responsibilities']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex gap-3"><i class="fa-solid fa-check text-blue-500 mt-1"></i> <?php echo e($res); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section id="projects" class="py-20">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-12 text-center italic">Featured Projects</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <?php $__currentLoopData = $data['projects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="group glass border border-white/5 p-8 rounded-2xl hover:border-blue-500/50 transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <i class="fa-solid fa-code text-blue-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3"><?php echo e($project['name']); ?></h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        <?php echo e($project['description'] ?? (isset($project['details']) ? implode(', ', $project['details']) : 'Pengembangan sistem terintegrasi menggunakan teknologi terkini.')); ?>

                    </p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section id="skills" class="py-20 bg-blue-600/5">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-16 text-center">Tech Stack & Mastery</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <?php $__currentLoopData = $data['technical_skills']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $skills): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-slate-900 border border-white/5 p-6 rounded-2xl">
                    <h3 class="text-blue-400 font-mono text-sm uppercase tracking-widest mb-6"><?php echo e(str_replace('_', ' ', $category)); ?></h3>
                    <div class="flex flex-wrap gap-2">
                        <?php $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $title => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $__currentLoopData = (is_array($items) ? $items : [$items]); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="bg-white/5 hover:bg-white/10 border border-white/10 px-4 py-2 rounded-lg text-sm transition">
                                <?php echo e($item); ?>

                            </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section id="github" class="py-20 bg-slate-900/30">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-12 italic">GitHub Activity</h2>
        
        <div class="flex flex-col items-center gap-8">
            <div class="w-full overflow-hidden rounded-xl border border-white/10 p-4 glass">
                <img src="https://ghchart.rshah.org/3b82f6/dwikiputra18" 
                     alt="GitHub Contribution Chart" 
                     class="w-full h-auto grayscale hover:grayscale-0 transition-all duration-500" />
            </div>
<div class="grid md:grid-cols-2 gap-8 items-center justify-center">
    <img src="https://github-readme-stats.vercel.app/api?username=dwikiputra18&show_icons=true&theme=tokyonight" 
         alt="GitHub Stats" class="w-full h-auto">
    
    <img src="https://github-readme-stats.vercel.app/api/top-langs/?username=dwikiputra18&layout=compact&theme=tokyonight" 
         alt="Top Languages" class="w-full h-auto">
</div>
        </div>
    </div>
</section>

    <footer class="py-12 border-t border-white/5 text-center">
        <p class="text-slate-500 text-sm">Powered By WiklyCode.dev 2026.</p>
    </footer>

</body>
</html><?php /**PATH /home/dwiki/Documents/website/personal_portfolio/resources/views/portfolio.blade.php ENDPATH**/ ?>