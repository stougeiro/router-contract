<?php declare(strict_types=1);

namespace STDW\Contract\Http\Router;


interface RouteInterface
{
    /**
     * @return string
     */
    public function getUri(): string;

    /**
     * The normalized route pattern used for matching, with placeholders
     * intact and leading/trailing slashes trimmed (e.g. "users/{id:int}").
     *
     * @return string
     */
    public function getMap(): string;

    /**
     * @return string
     */
    public function getController(): string;

    /**
     * @return array<string, mixed>
     */
    public function getVariables(): array;

    /**
     * @return array{
     *   uri: string,
     *   map: string,
     *   controller: string,
     *   variables: array<string, mixed>
     * }
     */
    public function getData(): array;
}
