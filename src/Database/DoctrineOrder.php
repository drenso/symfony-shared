<?php

namespace Drenso\Shared\Database;

/**
 * Convenient replacement for Criteria::ASC and Criteria::DESC, to be used in Doctrine ORM context.
 *
 * @deprecated This class is no longer needed, use native SortDirection enum instead (PHP 8.6 or polyfill)
 */
final class DoctrineOrder
{
  final public const string ASC  = 'ASC';
  final public const string DESC = 'DESC';
}
