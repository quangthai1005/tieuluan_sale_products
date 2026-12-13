<?php

namespace App\Repositories\Contracts;

use App\Exceptions\RepositoryException;
use App\Repositories\BaseRepositoryInterface;
use Illuminate\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

abstract class BaseRepository implements BaseRepositoryInterface
{
    /**
     * @var Application
     */
    protected $app;

    /**
     * @var Model
     */
    protected $model;

    /**
     * @var array
     */
    protected $fieldSearchable = [];

    /**
     * @var \Closure
     */
    protected $scopeQuery = null;

    /**
     * @param Application $app
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
        $this->makeModel();
        $this->boot();
    }

    /**
     *
     */
    public function boot()
    {
        //
    }

    public function when($condition, \Closure $callback)
    {
        $this->model = $this->model->when($condition, $callback);
        return $this;
    }

    /**
     * @throws RepositoryException
     */
    public function resetModel()
    {
        $this->makeModel();
    }

    /**
     * Specify Model class name
     *
     * @return string
     */
    abstract public function model();

    /**
     * @return Model
     * @throws RepositoryException
     */
    public function makeModel()
    {
        $model = $this->app->make($this->model());

        if (!$model instanceof Model) {
            throw new RepositoryException("Class {$this->model()} must be an instance of Illuminate\\Database\\Eloquent\\Model");
        }

        return $this->model = $model;
    }

    /**
     * Get Searchable Fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Query Scope
     *
     * @param \Closure $scope
     *
     * @return $this
     */
    public function scopeQuery(\Closure $scope)
    {
        $this->scopeQuery = $scope;

        return $this;
    }

    /**
     * Retrieve data array for populate field select
     *
     * @param string $column
     * @param string|null $key
     *
     * @return \Illuminate\Support\Collection|array
     */
    public function lists($column, $key = null)
    {

        return $this->model->lists($column, $key);
    }

    /**
     * Retrieve data array for populate field select
     * Compatible with Laravel 5.3
     * @param string $column
     * @param string|null $key
     *
     * @return \Illuminate\Support\Collection|array
     */
    public function pluck($column, $key = null)
    {

        return $this->model->pluck($column, $key);
    }

    /**
     * Sync relations
     *
     * @param $id
     * @param $relation
     * @param $attributes
     * @param bool $detaching
     * @return mixed
     */
    public function sync($id, $relation, $attributes, $detaching = true)
    {
        return $this->find($id)->{$relation}()->sync($attributes, $detaching);
    }

    /**
     * SyncWithoutDetaching
     *
     * @param $id
     * @param $relation
     * @param $attributes
     * @return mixed
     */
    public function syncWithoutDetaching($id, $relation, $attributes)
    {
        return $this->sync($id, $relation, $attributes, false);
    }

    /**
     * Retrieve all data of repository
     *
     * @param array $columns
     *
     * @return mixed
     */
    public function all($columns = ['*'])
    {
        $this->applyScope();

        if ($this->model instanceof Builder) {
            $results = $this->model->get($columns);
        } else {
            $results = $this->model->all($columns);
        }

        $this->resetModel();
        $this->resetScope();

        return $results;
    }

    /**
     * Count results of repository
     *
     * @param array $where
     * @param string $columns
     *
     * @return int
     */
    public function count(array $where = [], $columns = '*')
    {
        $this->applyScope();

        if ($where) {
            $this->applyConditions($where);
        }

        $result = $this->model->count($columns);

        $this->resetModel();
        $this->resetScope();

        return $result;
    }

    /**
     * Alias of All method
     *
     * @param array $columns
     *
     * @return mixed
     */
    public function get($columns = ['*'])
    {
        return $this->all($columns);
    }


    /**
     * Get data
     *
     * @param array $conditions
     * @param int $limit
     * @param array $relations
     * @param array $orderBys
     * @param array $columns
     *  @return mixed
     *
     */
    public function getCustom(
        array $conditions = [],
        int $limit = -1,
        array $relations = [],
        array $orderBys = null,
        array $columns = ['*']
    ) {
        if (!empty($conditions)) {
            $this->where($conditions);
        }
        if (!empty($relations)) {
            $this->with($relations);
        }

        if (!empty($orderBys)) {
            foreach ($orderBys as $column => $direction) {
                $this->orderBy($column, $direction);
            }
        }

        if ($limit == -1) {
            return $this->all($columns);
        }
        return $this->paginate(limit: $limit, columns: $columns);
    }


    /**
     * Retrieve first data of repository
     *
     * @param array $columns
     *
     * @return mixed
     */
    public function first($columns = ['*'])
    {
        $this->applyScope();

        $results = $this->model->first($columns);

        $this->resetModel();

        return $results;
    }

    /**
     * Set the "limit" value of the query.
     *
     * @param  int $value
     * @return mixed
     */
    public function limit($limit)
    {
        $this->applyScope();
        $results = $this->model->limit($limit);

        $this->resetModel();

        return $results;
    }

    /**
     * Retrieve all data of repository, paginated
     *
     * @param null|int $limit
     * @param array $columns
     * @param string $method
     *
     * @return mixed
     */
    public function paginate($limit = null, $columns = ['*'], $method = "paginate")
    {
        $this->applyScope();
        $limit = is_null($limit) ? config('repository.pagination.limit', 15) : $limit;
        $maxLimit = config('repository.pagination.max', 50);
        if ($limit > $maxLimit) {
            $limit = $maxLimit;
        }
        $results = $this->model->{$method}($limit, $columns);
        $results->appends(app('request')->query());
        $this->resetModel();

        return $results;
    }

    /**
     * Retrieve all data of repository, cursor paginated
     *
     * @param int $perPage
     * @param array $columns
     * @param string $cursorName
     * @param string|null $cursor
     *
     * @return \Illuminate\Contracts\Pagination\CursorPaginator
     */
    public function cursorPaginate($perPage = 15, $columns = ['*'], $cursorName = 'cursor', $cursor = null)
    {
        $this->applyScope();
        $perPage = is_null($perPage) ? config('repository.pagination.limit', 15) : $perPage;
        $maxLimit = config('repository.pagination.max', 50);
        if ($perPage > $maxLimit) {
            $perPage = $maxLimit;
        }
        $results = $this->model->cursorPaginate($perPage, $columns, $cursorName, $cursor);
        $results->appends(app('request')->query());
        $this->resetModel();

        return $results;
    }

    /**
     * Retrieve all data of repository, simple paginated
     *
     * @param null|int $limit
     * @param array $columns
     *
     * @return mixed
     */
    public function simplePaginate($limit = null, $columns = ['*'])
    {
        return $this->paginate($limit, $columns, "simplePaginate");
    }

    /**
     * Find data by id
     *
     * @param       $id
     * @param array $columns
     *
     * @return mixed
     */
    public function find($id, $columns = ['*'])
    {
        $this->applyScope();
        $model = $this->model->findOrFail($id, $columns);
        $this->resetModel();

        return $model;
    }

    /**
     * Find data by field and value
     *
     * @param       $field
     * @param       $value
     * @param array $columns
     *
     * @return mixed
     */
    public function findByField($field, $value = null, $columns = ['*'])
    {
        $this->applyScope();
        $model = $this->model->where($field, '=', $value)->get($columns);
        $this->resetModel();

        return $model;
    }

    /**
     * Find data by multiple fields
     *
     * @param array $where
     * @param array $columns
     *
     * @return mixed
     */
    public function findWhere(array $where, $columns = ['*'])
    {
        $this->applyScope();

        $this->applyConditions($where);

        $model = $this->model->get($columns);
        $this->resetModel();

        return $model;
    }

    /**
     * Find data by multiple values in one field
     *
     * @param       $field
     * @param array $values
     * @param array $columns
     *
     * @return mixed
     */
    public function findWhereIn($field, array $values, $columns = ['*'])
    {
        $this->applyScope();
        $model = $this->model->whereIn($field, $values)->get($columns);
        $this->resetModel();

        return $model;
    }

    /**
     * Find data by multiple values in one field
     *
     * @param       $field
     * @param array $values
     * @param array $columns
     *
     * @return mixed
     */
    public function whereInList($field, array $values, $columns = ['*'])
    {
        $this->applyScope();
        $this->model = $this->model->whereIn($field, $values);

        return $this;
    }

    /**
     * Find data by excluding multiple values in one field
     *
     * @param       $field
     * @param array $values
     * @param array $columns
     *
     * @return mixed
     */
    public function findWhereNotIn($field, array $values, $columns = ['*'])
    {
        $this->applyScope();
        $model = $this->model->whereNotIn($field, $values)->get($columns);
        $this->resetModel();

        return $model;
    }

    /**
     * Find data by between values in one field
     *
     * @param       $field
     * @param array $values
     * @param array $columns
     *
     * @return mixed
     */
    public function findWhereBetween($field, array $values, $columns = ['*'])
    {
        $this->applyScope();
        $model = $this->model->whereBetween($field, $values)->get($columns);
        $this->resetModel();
        return $model;
    }

    /**
     * Save a new entity in repository
     *
     * @throws //ValidatorException
     *
     * @param array $attributes
     *
     * @return mixed
     */
    public function create(array $attributes)
    {
        $model = $this->model->create($attributes);
        return $model;
    }

    /**
     * Insert entity in repository
     * @param array $data
     * @return void
     */
    public function insert(array $data)
    {
        $this->model->insert($data);
    }

    /**
     * Update a entity in repository by id
     *
     * @throws //ValidatorException
     *
     * @param array $attributes
     * @param       $id
     *
     * @return mixed
     */
    public function update(array $attributes, $id)
    {
        $this->applyScope();

        $model = $this->model->findOrFail($id);

        $model->update($attributes);
        return $model;
    }

    /**
     * Update or Create an entity in repository
     *
     * @throws //ValidatorException
     *
     * @param array $attributes
     * @param array $values
     *
     * @return mixed
     */
    public function updateOrCreate(array $attributes, array $values = [])
    {
        $this->applyScope();

        $model = $this->model->updateOrCreate($attributes, $values);

        $this->resetModel();
        return $model;
    }

    /**
     * Delete a entity in repository by id
     *
     * @param $id
     *
     * @return int
     */
    public function delete($id)
    {
        $this->applyScope();

        $model = $this->find($id);
        $originalModel = clone $model;

        $this->resetModel();

        $deleted = $model->delete();

        return $deleted;
    }

    /**
     * Delete multiple entities by given criteria.
     *
     * @param array $where
     *
     * @return int
     */
    public function deleteWhere(array $where)
    {
        $this->applyScope();

        $this->applyConditions($where);

        $deleted = $this->model->delete();

        $this->resetModel();

        return $deleted;
    }

    /**
     * Check if entity has relation
     *
     * @param string $relation
     *
     * @return $this
     */
    public function has($relation)
    {
        $this->model = $this->model->has($relation);

        return $this;
    }

    /**
     * Load relations
     *
     * @param array|string $relations
     *
     * @return $this
     */
    public function with($relations)
    {
        $this->model = $this->model->with($relations);

        return $this;
    }

    /**
     * Add subselect queries to count the relations.
     *
     * @param  mixed $relations
     * @return $this
     */
    public function withCount($relations)
    {
        $this->model = $this->model->withCount($relations);
        return $this;
    }

    /**
     * Load relation with closure
     *
     * @param string $relation
     * @param \closure $closure
     *
     * @return $this
     */
    public function where(array $where, $columns = ['*'])
    {
        $this->applyScope();

        $this->applyConditions($where);
        return $this;
    }

    /**
     * Apply a closure to the query.
     *
     * @param \Closure $closure
     * @param array $columns
     * @return mixed
     */
    public function whereClosure(\Closure $closure)
    {
        // Start a new query
        $query = $this->model->newQuery();

        // Apply the closure to the query
        $query->where(function ($query) use ($closure) {
            $closure($query);
        });

        return $this;
    }

    /**
     * Load relation with closure
     *
     * @param string $relation
     * @param \closure $closure
     *
     * @return $this
     */
    public function whereHas($relation, $closure)
    {
        $this->model = $this->model->whereHas($relation, $closure);

        return $this;
    }


    /**
     * Where not in
     *
     * @param       $field
     * @param array $values
     * @param array $columns
     *
     * @return mixed
     */
    public function whereNotIn($field, array $values, $columns = ['*'])
    {
        return $this->model->whereNotIn($field, $values)->get($columns);
    }

    /**
     * Set hidden fields
     *
     * @param array $fields
     *
     * @return $this
     */
    public function hidden(array $fields)
    {
        $this->model->setHidden($fields);

        return $this;
    }

    public function orderBy($column, $direction = 'asc')
    {
        $this->model = $this->model->orderBy($column, $direction);

        return $this;
    }

    /**
     * Set visible fields
     *
     * @param array $fields
     *
     * @return $this
     */
    public function visible(array $fields)
    {
        $this->model->setVisible($fields);

        return $this;
    }

    /**
     * Reset Query Scope
     *
     * @return $this
     */
    public function resetScope()
    {
        $this->scopeQuery = null;

        return $this;
    }

    /**
     * Apply scope in current Query
     *
     * @return $this
     */
    protected function applyScope()
    {
        if (isset($this->scopeQuery) && is_callable($this->scopeQuery)) {
            $callback = $this->scopeQuery;
            $this->model = $callback($this->model);
        }

        return $this;
    }

    /**
     * Applies the given where conditions to the model.
     *
     * @param array $where
     * @return void
     */
    protected function applyConditions(array $where)
    {
        foreach ($where as $field => $value) {
            if (is_array($value)) {
                list($field, $condition, $val) = $value;
                $this->model = $this->model->where($field, $condition, $val);
            } else {
                $this->model = $this->model->where($field, '=', $value);
            }
        }
    }


    /**
     * Trigger method calls to the model
     *
     * @param string $method
     * @param array $arguments
     *
     * @return mixed
     */
    public function __call($method, $arguments)
    {
        $this->applyScope();

        return call_user_func_array([$this->model, $method], $arguments);
    }

    public function transaction($callback)
    {
        $status = DB::transaction(function () use ($callback) {
            try {
                call_user_func($callback);
                DB::commit();
                return [
                    'status' => 200
                ];
            } catch (\Throwable $th) {
                DB::rollBack();
                return [
                    'status' => 500,
                    'message' => $th
                ];
            }
        });
        return $status;
    }

    /**
     * set Connection
     *
     * @param  string $connection
     * @return $this
     */
    public function setConnection($connection)
    {
        $this->model->setConnection($connection);
        return $this;
    }

    /**
     * replicate Model
     *
     * @param  int $id id of old model
     * @return int|null $id id of new model
     */
    public function replicateModel($id, $updateData = [])
    {
        $this->applyScope();
        $oldModel = $this->model->find($id);
        if ($oldModel) {
            $newModel = $oldModel->replicate();
        } else {
            return null;
        }
        // update some columns in new model if $updateData is not empty
        if (!empty($updateData)) {
            foreach ($updateData as $key => $value) {
                $newModel->$key = $value;
            }
        }
        $newModel->save();
        $this->resetModel();
        $this->resetScope();
        return $newModel->id;
    }


    /**
     * provide statistics value (count) for a model based on a given column
     * @param  string $column
     * @param  string $operator
     * @param  string $value
     */
    public function statistics($column, $operator, $value)
    {
        $this->applyScope();
        $statistics = $this->model->where($column, $operator, $value)->count();
        $this->resetModel();
        $this->resetScope();
        return $statistics;
    }

    /**
     * casting value
     * @param array [key => type]
     */
    public function setCasting(array $casts)
    {
        $this->model->setCasting($casts);
    }

    public function getConnection()
    {
        return $this->model->connection;
    }

    public function getBuilder()
    {
        return $this->model;
    }

    public function search(string $keyword, int $limit = null, array $columnSearchs = [], array $columns = ['*'], $method = "paginate")
    {

        $limit = is_null($limit) ? config('repository.pagination.limit', 15) : $limit;
        $maxLimit = config('repository.pagination.max', 50);
        if ($limit > $maxLimit) {
            $limit = $maxLimit;
        }

        $query = $this->model->where(function ($query) use ($keyword, $columnSearchs, $columns) {
            if (!empty($columnSearchs)) {
                foreach ($columnSearchs as $column) {
                    $query->orWhere($column, 'LIKE', "%$keyword%");
                }
            } else {
                // Nếu không có cột cụ thể, <fa :icon="'fa-solid fa-search'"></fa> theo tất cả các cột
                $tableColumns = $this->model->getConnection()->getSchemaBuilder()->getColumnListing($this->model->getTable());
                foreach ($tableColumns as $column) {
                    $query->orWhere($column, 'LIKE', "%$keyword%");
                }
            }
        });


        if ($limit != -1) {
            $results = $query->{$method}($limit, $columns);
            $results->appends(app('request')->query());
            if ($method == "paginate") {
                $results->onEachSide(1);
            }
        } else {
            $results = $query->get();
        }


        return $results;
    }
}
