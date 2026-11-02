<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EducationPagesTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function educationPages(): array
    {
        return [
            'home' => ['/', 'AnemiaCare: Kenali Anemia, Cegah Sejak Dini'],
            'introduction' => ['/mengenal-anemia', 'Mengenal anemia lebih dekat'],
            'causes' => ['/penyebab-faktor-risiko', 'Penyebab dan faktor risiko'],
            'symptoms' => ['/gejala-dampak-anemia', 'Gejala dan dampak anemia'],
            'prevention' => ['/pencegahan-anemia', 'Pencegahan anemia'],
            'examination' => ['/pemeriksaan-penanganan', 'Pemeriksaan dan penanganan'],
            'references' => ['/referensi', 'Referensi dan kredit akademik'],
        ];
    }

    #[DataProvider('educationPages')]
    public function test_education_page_renders_expected_heading(string $path, string $heading): void
    {
        $response = $this->get($path);

        $response->assertOk();
        $response->assertSee($heading);
        $response->assertSee('AnemiaCare');
    }

    public function test_reference_page_renders_academic_credits_and_medical_disclaimer(): void
    {
        $response = $this->get('/referensi');

        $response->assertOk();
        $response->assertSee('Rayya Syakira');
        $response->assertSee('2413201029');
        $response->assertSee('Dr. Eka Budi Satria, SKM., MPH.');
        $response->assertSee('tidak dimaksudkan untuk mendiagnosis');
    }
}
