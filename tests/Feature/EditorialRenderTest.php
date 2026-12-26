<?php

namespace Tests\Feature;

use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class EditorialRenderTest extends TestCase
{
    private function mockUser(): object
    {
        return (object) [
            'name' => 'Lazuardi' . '<br/>' . 'Irham Karaman',
            'email' => 'irham@example.com',
            'avatar' => 'avatar.jpg',
            'favicon' => 'favicon.ico',
            'about' => '<p>Web developer berbasis di Indonesia. Fokus pada Laravel &amp; PHP.</p>',
            'whatsapp' => '08123456789',
            'facebook' => '',
            'instagram' => 'https://instagram.com/x',
            'github' => 'https://github.com/irham',
            'linkedin' => 'https://linkedin.com/in/irham',
            'address' => 'Indonesia',
            'birthdate' => '2000-01-01',
        ];
    }

    private static function mockRow(array $props): object
    {
        // Eloquent-style dummy so route('...', $row) can resolve getRouteKey() => id
        $m = new class extends \Illuminate\Database\Eloquent\Model {
            protected $guarded = [];
        };
        foreach ($props as $k => $v) {
            $m->setAttribute($k, $v);
        }
        return $m;
    }

    private function sharedData(): array
    {
        $m = fn (array $p) => self::mockRow($p);
        return [
            'user' => $this->mockUser(),
            'services' => collect([
                $m(['id'=>1,'title'=>'Web Development','description'=>'Laravel apps','icon'=>'icon.svg']),
                $m(['id'=>2,'title'=>'UI/UX','description'=>'Design','icon'=>'icon2.svg']),
            ]),
            'teams' => collect([$m(['id'=>1,'name'=>'Tim A','description'=>'Dev','avatar'=>'t.jpg'])]),
            'technologies' => collect([$m(['id'=>1,'url'=>'https://laravel.com','image'=>'t.svg'])]),
            'educations' => collect([$m(['id'=>1,'school'=>'Univ','description'=>'S1','start_date'=>'2018','end_date'=>'2022'])]),
            'experiences' => collect([$m(['id'=>1,'title'=>'Dev','description'=>'Kerja','start_date'=>'2022','end_date'=>'now'])]),
            'skills' => collect([$m(['id'=>1,'title'=>'PHP','range'=>90])]),
            'portfolios' => collect([$m(['id'=>1,'title'=>'Proyek A','image'=>'p.jpg','url'=>'https://x.com','category'=>$m(['name'=>'Web','slug'=>'web'])])]),
            'categories' => collect([$m(['id'=>1,'name'=>'Web','slug'=>'web'])]),
            'blogs' => collect([$m(['id'=>1,'title'=>'Artikel','description'=>'desc','image'=>'b.jpg','content'=>'<p>isi</p>','published_at'=>'2024-01-01'])]),
        ];
    }

    /** @dataProvider pageProvider */
    public function test_public_pages_render_clean(string $view, array $extra): void
    {
        view()->share('errors', new ViewErrorBag);
        $data = array_merge($this->sharedData(), $extra);

        $html = view($view, $data)->render();

        $this->assertIsString($html);
        $this->assertNotEmpty($html);
        // Name <br/> literal must NOT leak
        $this->assertStringNotContainsString('Lazuardi<br/>', $html);
        $this->assertStringNotContainsString('Lazuardi<br>', $html);
        // No admin/login links in public
        $this->assertDoesNotMatchRegularExpression('/route\([\'"](login|dashboard)/', $html);
    }

    public static function pageProvider(): array
    {
        $post = self::mockRow(['id'=>1,'title'=>'Artikel','description'=>'desc','image'=>'b.jpg','content'=>'<p>isi</p>','published_at'=>'2024-01-01']);
        $portfolio = self::mockRow(['id'=>1,'title'=>'Proyek A','image'=>'p.jpg','url'=>'https://x.com','category'=>self::mockRow(['name'=>'Web','slug'=>'web'])]);
        return [
            'home' => ['public.home', []],
            'about' => ['public.about', []],
            'projects' => ['public.projects', ['activeCategory'=>null]],
            'project' => ['public.project', ['portfolio'=>$portfolio]],
            'blog' => ['public.blog', []],
            'blog-post' => ['public.blog-post', ['post'=>$post]],
            'contact' => ['public.contact', []],
        ];
    }
}
