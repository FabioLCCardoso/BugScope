@props(['project'])
<span class="project-icon swatch-{{ ($project->id - 1) % 5 }}">{{ $project->initials() }}</span>
