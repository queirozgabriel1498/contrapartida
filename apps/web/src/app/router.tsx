import { createBrowserRouter, createMemoryRouter } from 'react-router'
import type { RouteObject } from 'react-router'
import { HomePage } from '../pages/HomePage'
import { AppLayout } from './AppLayout'

export const routes: RouteObject[] = [
  {
    element: <AppLayout />,
    children: [{ index: true, element: <HomePage /> }],
  },
]

export const createAppRouter = () => createBrowserRouter(routes)

export const createTestRouter = (initialPath = '/') =>
  createMemoryRouter(routes, { initialEntries: [initialPath] })
