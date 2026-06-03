<?php 
$error = $error ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Taskly</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=Outfit:wght@100..900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=Figtree:ital,wght@0,300..900;1,300..900&family=Outfit:wght@100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
  <div id="app" class="min-h-screen w-full bg-background px-4 py-10">
    <div class="mx-auto w-full max-w-6xl overflow-hidden rounded-3xl border border-border bg-surface/60 shadow-card backdrop-blur">
      <div class="flex items-center gap-2 w-full bg-background/60 px-3 py-4">
        <div class="rounded-full w-3 h-3 bg-destructive/80"></div>
        <div class="rounded-full w-3 h-3 bg-warning/80"></div>
        <div class="rounded-full w-3 h-3 bg-success/80"></div>
      </div>
      <div class="grid lg:grid-cols-2 w-full lg:min-h-160">
        <div class="p-10 lg:p-20 space-y-6 lg:flex lg:flex-col lg:justify-center">
          <div>
            <h2 class="text-2xl font-bold text-foreground">Create Account</h2>
            <p class="text-muted-foreground my-2 text-xs lg:text-sm">
              Start organizing your tasks in under a minute
            </p>
          </div>
          <div>
            <form action="/register" method="POST">
              <div class="mb-4 space-y-2">
                <label for="name" class="block text-xs lg:text-xs tracking-[0.18em] text-muted-foreground uppercase">Full Name</label>
                <input name="name" required type="text" id="name" autocomplete="name" class="bg-surface/70 text-foreground placeholder:text-muted-foreground border border-border w-full mb-4 h-12 p-3 rounded-xl focus:border-primary focus:outline-none focus:ring-0" placeholder="John Doe" />
              </div>
              <div class="mb-4 space-y-2">
                <label for="email" class="block text-xs lg:text-xs tracking-[0.18em] text-muted-foreground uppercase">Email</label>
                <input name="email" required type="email" id="email" autocomplete="email" class="bg-surface/70 text-foreground placeholder:text-muted-foreground border border-border w-full mb-4 h-12 p-3 rounded-xl focus:border-primary focus:outline-none focus:ring-0" placeholder="you@example.com" />
              </div>
              <div class="flex gap-4">
                <div class="mb-4 space-y-2">
                  <label for="password" class="block text-xs lg:text-xs tracking-[0.18em] text-muted-foreground mt-4 uppercase">Password</label>
                  <input name="password" required type="password" id="password" autocomplete="new-password" minlength="6" class="bg-surface/70 text-foreground placeholder:text-muted-foreground border border-border w-full mb-4 h-12 p-3 rounded-xl focus:border focus:border-primary focus:outline-none focus:ring-0" placeholder="••••••••"/>
                </div>
                <div class="mb-4 space-y-2">
                  <label for="confirm-password" class="block text-xs lg:text-xs tracking-[0.18em] text-muted-foreground mt-4 uppercase">Confirm Password</label>
                  <input name="confirm-password" required type="password" id="confirm-password" autocomplete="new-password" minlength="6" class="bg-surface/70 text-foreground placeholder:text-muted-foreground border border-border w-full mb-4 h-12 p-3 rounded-xl focus:border focus:border-primary focus:outline-none focus:ring-0" placeholder="••••••••"/>
                </div>
              </div>
              <button type="submit" class="bg-gradient-primary text-primary-foreground shadow-elegant font-medium text-sm w-full p-3 rounded-xl hover:opacity-95">Create</button>
            </form>
            <?php if ($error): ?>
              <div class="mt-10 bg-red-500/10 border border-red-500/30 text-red-400 text-sm px-4 py-3 rounded-lg mb-5">
                <?= htmlspecialchars($error) ?>
              </div>
            <?php endif; ?>
          </div>
          <div class="text-center">
            <p class="text-xs lg:text-sm text-muted-foreground">
              Already have an account? <a href="/" class="text-primary-glow hover:underline">Sign in</a>
            </p>
          </div>
        </div>
        <div class="bg-gradient-deep p-10 lg:p-12 lg:flex lg:flex-col lg:justify-between">
          <div class="flex items-center mb-5 gap-3">
            <div  class="rounded-full w-10 h-10 bg-gradient-primary text-foreground shadow-elegant flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 5l0 14" />
                <path d="M5 12l14 0" />
              </svg>
            </div>
            <span class="font-display font-bold text-xl text-foreground">Taskly</span> 
          </div>
          <div class="space-y-3">
            <h1 class="font-display text-4xl lg:text-5xl text-foreground font-semibold leading-tight">
              Join those who make it happen.
            </h1>
            <p class="text-sm text-muted-foreground w-3/4">
              Clear lists, visible priorities, and a board that breathes. Welcome to your new work rhythm.
            </p>
          </div>
          <p class="text-xs lg:text-sm text-muted-foreground uppercase">
            Safe · Private · Yours
          </p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>