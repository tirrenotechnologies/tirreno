<?php

declare(strict_types=1);

namespace Tests\Unit\Models\Grid;

use Base;
use PHPUnit\Framework\TestCase;
use Tests\Support\Models\Grid\TestGridQuery;

/**
 * @covers \Tirreno\Models\Grid\Base\Query::applyOrder
 */
final class BaseQueryApplyOrderTest extends TestCase {
    private Base $f3;

    protected function setUp(): void {
        parent::setUp();

        $this->f3 = Base::instance();

        $this->f3->clear('REQUEST');
        $this->f3->clear('PARAMS');
        $this->f3->clear('GET');
        $this->f3->clear('POST');
        $this->f3->clear('BODY');
        $this->f3->clear('HEADERS');

        tirreno('request')->resetPayloadCache();
    }

    protected function tearDown(): void {
        tirreno('request')->resetPayloadCache();

        parent::tearDown();
    }

    public function testApplyOrderUsesDefaultOrderWhenRequestIsEmpty(): void {
        $query = new TestGridQuery();

        $sql = 'SELECT * FROM event';

        $query->exposeApplyOrder($sql);

        $this->assertSame(
            'SELECT * FROM event ORDER BY event.id ASC',
            $sql
        );
    }

    public function testApplyOrderUsesRequestOrderForAllowedColumns(): void {
        // The grid sends the column name itself, not a DataTables column index.
        $this->f3->set('GET.order', [
            [
                'col' => 'event.lastseen',
                'dir' => 'desc',
            ],
            [
                'col' => 'event.country',
                'dir' => 'asc',
            ],
        ]);

        tirreno('request')->resetPayloadCache();

        $query = new TestGridQuery();

        $sql = 'SELECT * FROM event';

        $query->exposeApplyOrder($sql);

        $this->assertSame(
            'SELECT * FROM event ORDER BY event.lastseen DESC, event.country ASC',
            $sql
        );
    }

    public function testApplyOrderIgnoresDisallowedColumns(): void {
        $this->f3->set('GET.order', [
            [
                'col' => 'event.password',
                'dir' => 'asc',
            ],
        ]);

        tirreno('request')->resetPayloadCache();

        $query = new TestGridQuery();

        $sql = 'SELECT * FROM event';

        $query->exposeApplyOrder($sql);

        $this->assertSame(
            'SELECT * FROM event ORDER BY event.id ASC',
            $sql
        );
    }

    public function testApplyOrderIgnoresUnknownDirection(): void {
        $this->f3->set('GET.order', [
            [
                'col' => 'event.country',
                'dir' => 'foobar',
            ],
        ]);

        tirreno('request')->resetPayloadCache();

        $query = new TestGridQuery();

        $sql = 'SELECT * FROM event';

        $query->exposeApplyOrder($sql);

        $this->assertSame(
            'SELECT * FROM event ORDER BY event.id ASC',
            $sql
        );
    }
}
