import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import {Head, Link, router} from "@inertiajs/react";
import {TASK_STATUS_TEXT_MAP} from "@/constants.jsx";
import {TASK_STATUS_CLASS_MAP} from "@/constants.jsx";

import TextInput from "@/Components/TextInput";
import SelectInput from "@/Components/SelectInput";
import {ChevronDownIcon, ChevronUpIcon} from "@heroicons/react/16/solid";
import TableHeading from "@/Components/TableHeading";
import TasksTable from "@/Pages/Tasks/TasksTable";

export default function Index({auth, tasks, queryParams = null, success, users}) {
  return (
    <AuthenticatedLayout
      user={auth.user}
      header={
        <div className="flex justify-between items-center">
          <h2 className="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tasks
          </h2>
          <Link href={route('tasks.create')}
                className="bg-emerald-500 py-1 px-3 text-white rounded transition-all hover:bg-emerald-600">
            Add New
          </Link>
        </div>
      }
    >
      <Head title="Tasks"/>
      <div className="py-12">
        <div className="max-w-8xl mx-auto sm:px-6 lg:px-8">
          {success && <div  className="bg-emerald-500 py-2 px-4 text-white rounded">
            {success}
          </div>}
        <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div className="p-6 text-gray-900 dark:text-gray-100">
            <TasksTable tasks={tasks}  queryParams={queryParams} users={users}/>
          </div>
        </div>
        </div>
      </div>
    </AuthenticatedLayout>
  )
}
